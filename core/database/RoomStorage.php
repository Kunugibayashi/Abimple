<?php
declare(strict_types=1);

// ルームの設定行を起点に、同じ部屋の更新を直列化する。
final class RoomStorage
{
  public function __construct(private readonly DatabaseInterface $database, private readonly int $id)
  {
    if ($id < 1) {
      throw new InvalidArgumentException('ルームIDが不正です。');
    }
  }

  private function definitions(): array
  {
    $primary = DB_DRIVER === 'mysql' ? 'BIGINT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    return [
      'chat_rooms' => "room_id BIGINT PRIMARY KEY, title VARCHAR(100) NOT NULL, guide TEXT NOT NULL,
        secret_type INTEGER NOT NULL DEFAULT 0, auto_exit_minutes INTEGER NOT NULL DEFAULT 0,
        reply_warning_minutes INTEGER NOT NULL DEFAULT 0,
        top_theme VARCHAR(80) NOT NULL DEFAULT 'default', log_theme VARCHAR(80) NOT NULL DEFAULT 'default',
        room_css TEXT NOT NULL, color VARCHAR(7) NOT NULL DEFAULT '#696969',
        background_color VARCHAR(7) NOT NULL DEFAULT '#f5f5f5',
        background_image VARCHAR(1000) NOT NULL DEFAULT '', allow_free_settings INTEGER NOT NULL DEFAULT 0,
        omikuji_1_enabled INTEGER NOT NULL DEFAULT 0, omikuji_1_type INTEGER NOT NULL DEFAULT 2,
        omikuji_1_name VARCHAR(10) NOT NULL DEFAULT '', omikuji_1_text TEXT NOT NULL,
        omikuji_2_enabled INTEGER NOT NULL DEFAULT 0, omikuji_2_type INTEGER NOT NULL DEFAULT 2,
        omikuji_2_name VARCHAR(10) NOT NULL DEFAULT '', omikuji_2_text TEXT NOT NULL,
        omikuji_3_enabled INTEGER NOT NULL DEFAULT 0, omikuji_3_type INTEGER NOT NULL DEFAULT 2,
        omikuji_3_name VARCHAR(10) NOT NULL DEFAULT '', omikuji_3_text TEXT NOT NULL,
        deck_enabled INTEGER NOT NULL DEFAULT 0, deck_type INTEGER NOT NULL DEFAULT 2,
        deck_name VARCHAR(10) NOT NULL DEFAULT '', deck_text TEXT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP",
      'chat_entries' => "id $primary, entry_key CHAR(32) NOT NULL, visit_key CHAR(32) NOT NULL UNIQUE,
        color VARCHAR(7) NOT NULL, background_color VARCHAR(7) NOT NULL, memo VARCHAR(200) NOT NULL, user_id BIGINT NOT NULL,
        character_id BIGINT NOT NULL UNIQUE, full_name VARCHAR(20) NOT NULL,
        entered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, last_seen_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        reply_wait_started_at DATETIME NULL DEFAULT NULL",
      'chat_logs' => "id $primary, entry_key CHAR(32) NOT NULL, character_id BIGINT NOT NULL DEFAULT 0,
        user_id BIGINT NOT NULL DEFAULT 0, user_name VARCHAR(20) NOT NULL DEFAULT '',
        kind VARCHAR(16) NOT NULL DEFAULT 'system', recipient_id BIGINT NOT NULL DEFAULT 0,
        memo VARCHAR(200) NOT NULL DEFAULT '', recipient_name VARCHAR(20) NOT NULL DEFAULT '', revision BIGINT NOT NULL DEFAULT 1,
        full_name VARCHAR(20) NOT NULL DEFAULT '', color VARCHAR(7) NOT NULL DEFAULT '#000000',
        background_color VARCHAR(7) NOT NULL DEFAULT '#ffffff', message_before TEXT NOT NULL,
        message TEXT NOT NULL, message_after TEXT NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP",
      'chat_onlines' => "id $primary, viewer_key CHAR(32) NOT NULL UNIQUE, last_seen_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP",
      'chat_ends' => "entry_key CHAR(32) PRIMARY KEY, room_id BIGINT NOT NULL, title VARCHAR(100) NOT NULL,
        participants TEXT NOT NULL, secret_type INTEGER NOT NULL, state VARCHAR(12) NOT NULL,
        ended_at DATETIME NULL",
      'chat_secrets' => 'room_id BIGINT PRIMARY KEY, keyword_hash VARCHAR(255) NOT NULL, revision BIGINT NOT NULL',
    ];
  }

  private function tables(): array
  {
    $tables = [];
    foreach ($this->definitions() as $name => $columns) {
      $tables[$name] = DB_DRIVER === 'mysql'
        ? '`' . TableName::mysql(DB_TABLE_PREFIX, $name, $this->id) . '`'
        : $this->database->table($name);
    }
    return $tables;
  }

  private function matchingTables(): array
  {
    $prefix = TableName::validate(DB_TABLE_PREFIX) . '__room_' . $this->id . '_';
    $names = $this->database->connection('rooms')->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    return array_values(array_filter($names, static fn(string $name) => str_starts_with($name, $prefix)));
  }

  public function dropTables(): void
  {
    if (DB_DRIVER === 'mysql') {
      foreach ($this->matchingTables() as $name) {
        $this->database->connection('rooms')->exec('DROP TABLE `' . str_replace('`', '``', $name) . '`');
      }
    }
  }

  public function create(string $path, string $title): void
  {
    // DDLの前に全件の文字数と既存表を確認する。
    $tables = $this->tables();
    $mysql = DB_DRIVER === 'mysql';
    if ($mysql && $this->matchingTables()) {
      throw new DomainException('ルーム専用のテーブルが既に存在します。');
    }
    $created = [];
    try {
      foreach ($this->definitions() as $name => $columns) {
        if ($mysql) {
          $connection = $this->database->connection('rooms');
          $suffix = ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin';
        } else {
          $file = $path . '/db/' . ($name === 'chat_ends' ? 'chat_rooms' : $name) . '.db';
          if ($name !== 'chat_ends' && file_exists($file)) {
            throw new DomainException('ひな形にDBファイルを置くことはできません。');
          }
          $connection = new PDO('sqlite:' . $file);
          $connection->exec('PRAGMA journal_mode = DELETE');
          $suffix = '';
        }
        $table = $tables[$name];
        $connection->exec("CREATE TABLE $table ($columns)$suffix");
        $created[] = $table;
        if ($name === 'chat_rooms') {
          $connection->prepare("INSERT INTO $table (room_id, title, guide, room_css,
            omikuji_1_text, omikuji_2_text, omikuji_3_text, deck_text) VALUES (?, ?, ?, '', '', '', '', '')")
            ->execute([$this->id, $title, 'チャットルーム説明']);
        } elseif ($name === 'chat_secrets') {
          $connection->prepare("INSERT INTO $table (room_id, keyword_hash, revision) VALUES (?, '', 0)")
            ->execute([$this->id]);
        }
      }
    } catch (Throwable $error) {
      if ($mysql) {
        foreach ($created as $table) {
          $this->database->connection('rooms')->exec("DROP TABLE $table");
        }
      }
      throw $error;
    }
  }

  // 他室の自動退室を処理するときも、この室のIDと接続から専用テーブル名を決める。
  public function prepareExtension(string $directory, array $item): array
  {
    return ExtensionStorage::prepareTables($this->database, $this->id, $directory, $item);
  }

  public function transaction(string $directory, array $related, callable $operation): mixed
  {
    $tables = $this->tables();
    $mysql = DB_DRIVER === 'mysql';
    foreach (['entry_exit_history', 'chat_log_files'] as $shared) {
      $tables[$shared] = $this->database->table($shared);
    }
    if ($mysql) {
      $connection = $this->database->connection('rooms');
    } else {
      if (!RoomDirectory::isValid($directory)) {
        throw new DomainException('ルーム識別子が不正です。');
      }
      $path = APP_ROOT . '/chat_rooms/rooms/' . $directory . '/db/';
      foreach (array_unique(['chat_rooms', ...$related]) as $name) {
        if (str_starts_with($name, 'extension:')) {
          $id = TableName::validate(substr($name, 10));
          $file = ExtensionStorage::path($directory, $id);
          if (!is_file($file)) {
            throw new DomainException('拡張機能のDBを確認できません。');
          }
          $connection->prepare("ATTACH DATABASE ? AS extension_$id")->execute([$file]);
          continue;
        }
        $folder = in_array($name, ['entry_exit_history', 'chat_log_files'], true)
          ? APP_ROOT . '/chat_rooms/db/' : $path;
        if (!isset($tables[$name]) || !is_file($folder . $name . '.db') || is_link($folder . $name . '.db')) {
          throw new DomainException('ルームのDBを確認できません。');
        }
        if ($name === 'chat_rooms') {
          $connection = new PDO('sqlite:' . $path . 'chat_rooms.db', null, null, [
            SQLiteDatabase::ATTR_OPEN_FLAGS => SQLiteDatabase::OPEN_READWRITE,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 5,
          ]);
        } else {
          $connection->prepare("ATTACH DATABASE ? AS db_$name")->execute([$folder . $name . '.db']);
        }
      }
    }
    return $this->database->transaction($connection, function (PDO $connection) use ($tables, $operation, $mysql) {
      $lock = $mysql ? ' FOR UPDATE' : '';
      $query = $connection->prepare("SELECT * FROM {$tables['chat_rooms']} WHERE room_id = ?$lock");
      $query->execute([$this->id]);
      $settings = $query->fetch();
      $query->closeCursor();
      if (!$settings) {
        throw new DomainException('対象のルームを確認できません。');
      }
      return $operation($connection, $tables, $settings);
    });
  }
}
