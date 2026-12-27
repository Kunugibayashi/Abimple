<?php
declare(strict_types=1);

final class RoomsRepository
{
  public function __construct(private readonly DatabaseInterface $database)
  {
  }

  public function find(int $id): ?array
  {
    $table = $this->database->table('rooms');
    $statement = $this->database->connection('rooms')->prepare("SELECT * FROM $table WHERE id = ?");
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
  }

  public function findDirectory(string $directory): ?array
  {
    $table = $this->database->table('rooms');
    $statement = $this->database->connection('rooms')->prepare("SELECT * FROM $table WHERE room_directory = ?");
    $statement->execute([$directory]);
    return $statement->fetch() ?: null;
  }

  public function reserve(array $values, string $key): int
  {
    $table = $this->database->table('rooms');
    $connection = $this->database->connection('rooms');
    $statement = $connection->prepare(
      "INSERT INTO $table (room_directory, published, display_order, room_key, state) VALUES (?, ?, ?, ?, 'creating')"
    );
    $statement->execute([$values['room_directory'], $values['published'], $values['display_order'], $key]);
    return (int) $connection->lastInsertId();
  }

  public function update(int $id, array $values): void
  {
    $table = $this->database->table('rooms');
    $statement = $this->database->connection('rooms')->prepare(
      "UPDATE $table SET room_directory = ?, published = ?, display_order = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?"
    );
    $statement->execute([$values['room_directory'], $values['published'], $values['display_order'], $id]);
  }

  public function setState(int $id, string $state): void
  {
    $table = $this->database->table('rooms');
    $this->database->connection('rooms')->prepare("UPDATE $table SET state = ? WHERE id = ?")->execute([$state, $id]);
  }

  public function remove(int $id): void
  {
    $table = $this->database->table('rooms');
    $this->database->connection('rooms')->prepare("DELETE FROM $table WHERE id = ?")->execute([$id]);
  }

  public function getManagementList(): array
  {
    $table = $this->database->table('rooms');
    return $this->database->connection('rooms')->query(
      "SELECT id, room_directory, published, display_order, state FROM $table ORDER BY display_order, id"
    )->fetchAll();
  }

  // 設定の読み込みは管理画面だけで行い、入室時の多重入室確認には追加しない。
  public function getManagementOverview(): array
  {
    $rooms = $this->getManagementList();
    foreach ($rooms as $index => $room) {
      $rooms[$index]['settings'] = null;
      if ($room['state'] !== 'active') {
        continue;
      }
      $id = (int) $room['id'];
      try {
        $rooms[$index]['settings'] = RoomLock::shared($id, function () use ($id, $room) {
          $current = $this->find($id);
          if (!$current || $current['room_directory'] !== $room['room_directory'] || !RoomContext::matches($current)) {
            return null;
          }
          return $this->getSettingsSummary($id, $current['room_directory']);
        });
      } catch (RuntimeException $error) {
        // 一部の設定が読めない場合も、他のルームの確認や台帳の操作は可能にする。
        error_log(date('c') . " ルーム設定一覧の取得失敗 ID=$id" . PHP_EOL, 3, APP_ROOT . '/system_log/errors.log');
      }
    }
    return $rooms;
  }

  private function getSettingsSummary(int $id, string $directory): ?array
  {
    // 候補の内容は取得せず、背景画像と追加CSSは設定の有無だけを返す。
    [$connection, $table] = $this->database->readRoomTable($id, $directory, 'chat_rooms');
    $columns = ['title', 'secret_type', 'allow_free_settings', 'auto_exit_minutes', 'reply_warning_minutes',
      'top_theme', 'log_theme', 'color', 'background_color',
      "TRIM(background_image) <> '' AS has_background_image", "TRIM(room_css) <> '' AS has_room_css"];
    foreach (array_keys(Room::GAMES) as $key) {
      $columns[] = $key . '_enabled';
      $columns[] = $key . '_type';
      $columns[] = $key . '_name';
    }
    $query = $connection->prepare('SELECT ' . implode(', ', $columns) . " FROM $table WHERE room_id = ?");
    $query->execute([$id]);
    $settings = $query->fetch();
    $query->closeCursor();
    if (!$settings) {
      return null;
    }
    $settings['extensions'] = array_column(RoomExtensions::discover($directory), 'name');
    return $settings;
  }

  public function getPublished(): array
  {
    $table = $this->database->table('rooms');
    $statement = $this->database->connection('rooms')->query(
      "SELECT id, room_directory FROM $table WHERE published = 1 AND state = 'active' ORDER BY display_order, id"
    );
    $rooms = [];
    foreach ($statement->fetchAll() as $row) {
      $id = (int) $row['id'];
      $directory = $row['room_directory'];
      if (!RoomDirectory::isValid($directory)) {
        continue;
      }
      try {
        $room = RoomLock::shared($id, function () use ($id, $directory) {
          $current = $this->find($id);
          if (!$current || !$current['published'] || $current['room_directory'] !== $directory
              || !RoomContext::matches($current)) {
            return null;
          }
          $lifecycle = new RoomLifecycle(new RoomStorage($this->database, $id), $id, $directory, $current['room_key']);
          return $lifecycle->run([], fn() => $this->getSummary($id, $directory), true);
        });
        if ($room !== null) {
          $room['id'] = $id;
          $room['url'] = RoomContext::endpoint($id, 'room_top');
          $rooms[] = $room;
        }
      } catch (RuntimeException $error) {
        // 作成・削除中などで読めない部屋は、他の部屋と切り離して扱う。
        error_log(date('c') . " ルーム一覧の取得失敗 ID=$id" . PHP_EOL, 3, APP_ROOT . '/system_log/errors.log');
      }
    }
    return $rooms;
  }

  private function getSummary(int $id, string $directory): ?array
  {
    [$settings, $table] = $this->database->readRoomTable($id, $directory, 'chat_rooms');
    $query = $settings->prepare("SELECT title, secret_type, color, background_color FROM $table WHERE room_id = ?");
    $query->execute([$id]);
    $room = $query->fetch();
    $query->closeCursor();
    if (!$room || !in_array($room['secret_type'], [0, 1, 2], true)) {
      return null;
    }
    $room['participants'] = [];
    // シークレット部屋では参加者データを読まない。キーワード部屋は人数だけを読む。
    if ($room['secret_type'] === 1) {
      return $room;
    }
    [$entries, $entryTable] = $this->database->readRoomTable($id, $directory, 'chat_entries');
    if ($room['secret_type'] === 2) {
      $count = (int) $entries->query("SELECT COUNT(*) FROM $entryTable")->fetchColumn();
      $room['participants'] = array_fill(0, $count, '―');
    } else {
      $room['participants'] = ChatParticipants::current($entries, $entryTable);
    }
    // 読み取り中に区分が変わった場合は前の公開条件で表示しない。
    $query->execute([$id]);
    $current = $query->fetch();
    return $current && $current['secret_type'] === $room['secret_type'] ? $room : null;
  }
}
