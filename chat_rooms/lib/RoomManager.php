<?php
declare(strict_types=1);

final class RoomManager
{
  private readonly RoomsRepository $rooms;

  public function __construct(private readonly DatabaseInterface $database)
  {
    $this->rooms = new RoomsRepository($database);
  }

  private function checkDirectory(string $directory, int $id): void
  {
    if (!RoomDirectory::isValid($directory)) {
      throw new DomainException('ルーム識別子が不正です。');
    }
    $existing = $this->rooms->findDirectory($directory);
    if ($existing && (int) $existing['id'] !== $id) {
      throw new DomainException('ルーム識別子 が既に登録されています。');
    }
  }

  private function current(array $expected): array
  {
    $room = $this->rooms->find((int) $expected['id']);
    if (!$room || $room !== $expected || !RoomDirectory::isValid($room['room_directory'])) {
      throw new DomainException('ルームの状態が変わりました。一覧から開き直してください。');
    }
    return $room;
  }

  public function create(array $values): int
  {
    return RoomLock::manage(0, function () use ($values) {
      $directory = $values['room_directory'];
      $this->checkDirectory($directory, 0);
      $path = RoomFactory::ROOT . $directory;
      if (file_exists($path) || is_link($path)) {
        throw new DomainException('同名のディレクトリがあるため作成できません。');
      }
      $key = bin2hex(random_bytes(16));
      $temporary = RoomFactory::temporary($key);
      $id = $this->rooms->reserve($values, $key);
      $storage = new RoomStorage($this->database, $id);
      $initialized = false;
      $moved = false;
      try {
        RoomFactory::copy(RoomFactory::ROOT . 'default', $temporary);
        if (!is_file($temporary . '/src/room_top.php') || !is_file($temporary . '/db/.htaccess')
            || file_put_contents($temporary . '/db/room.lock', $key, LOCK_EX) !== 32) {
          throw new DomainException('ひな形の入口とDB保存先を確認してください。');
        }
        $storage->create($temporary, 'チャットルームタイトル');
        $initialized = true;
        RoomFactory::move($temporary, $path, 'ルームを配置できません。');
        $moved = true;
        $this->rooms->setState($id, 'active');
      } catch (Throwable $error) {
        if ($moved) {
          RoomFactory::move($path, $temporary, '作成を取り消せません。管理一覧を確認してください。');
        }
        if ($initialized) {
          $storage->dropTables();
        }
        RoomFactory::discard($key);
        $this->rooms->remove($id);
        throw $error;
      }
      return $id;
    });
  }

  public function edit(array $expected, array $values): void
  {
    $id = (int) $expected['id'];
    RoomLock::manage($id, function () use ($expected, $values, $id) {
      $room = $this->current($expected);
      if (!RoomContext::matches($room)) {
        throw new DomainException('ルーム名の変更に失敗しました。保存先を確認してください。');
      }
      $this->checkDirectory($values['room_directory'], $id);
      $from = RoomFactory::ROOT . $room['room_directory'];
      $to = RoomFactory::ROOT . $values['room_directory'];
      if ($from !== $to) {
        RoomFactory::renameRoom($from, $to, $room['room_key']);
      }
      try {
        $this->rooms->update($id, $values);
      } catch (Throwable $error) {
        if ($from !== $to) {
          RoomFactory::renameRoom($to, $from, $room['room_key']);
        }
        throw $error;
      }
    });
  }

  public function delete(array $expected): void
  {
    $id = (int) $expected['id'];
    RoomLock::manage($id, function () use ($id, $expected) {
      $room = $this->current($expected);
      $directory = RoomFactory::ROOT . $room['room_directory'];
      $temporary = RoomFactory::temporary($room['room_key']);
      $message = 'ルームの削除に失敗しました。対象のディレクトリを確認してください。';
      $hasDirectory = file_exists($directory) || is_link($directory);
      if (($hasDirectory && !RoomContext::ownsDirectory($room)) || (!$hasDirectory && $room['state'] === 'active')) {
        throw new DomainException($message);
      }
      // MySQLのDDLは暗黙に確定する。未完了時は台帳を残し同じ削除操作で再開する。
      $this->rooms->setState($id, 'deleting');
      RoomArchive::discardUnregistered($this->database, $id);
      if ($hasDirectory) {
        RoomFactory::move($directory, $temporary, $message);
      }
      (new RoomStorage($this->database, $id))->dropTables();
      RoomFactory::discard($room['room_key']);
      $this->rooms->remove($id);
    });
  }
}
