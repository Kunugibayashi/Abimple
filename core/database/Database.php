<?php
declare(strict_types=1);

abstract class Database implements DatabaseInterface
{
  // キーはサイト共通の必須テーブル。ルーム・拡張機能の表は含めません。
  protected const TABLES = [
    'system_settings' => 'core',
    'users' => 'users',
    'characters' => 'characters',
    'information' => 'information',
    'letter_inbox' => 'letters',
    'letter_outbox' => 'letters',
    'rooms' => 'chat_rooms',
    'entry_exit_history' => 'chat_rooms',
    'chat_log_files' => 'chat_rooms',
  ];

  public static function connect(string $root): self
  {
    if (!in_array(DB_DRIVER, ['sqlite', 'mysql'], true)
        || !in_array(DB_DRIVER, PDO::getAvailableDrivers(), true)) {
      throw new InstallationException('config.php のDB種別とPHPのPDOドライバーを確認してください。');
    }
    return DB_DRIVER === 'sqlite' ? new SQLiteDatabase($root) : new MySQLDatabase();
  }

  protected function definitions(bool $mysql): array
  {
    $primaryKey = $mysql ? 'BIGINT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $timestamps = 'created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP';
    $letterFields = "id $primaryKey,
      to_user_id BIGINT NOT NULL, to_character_id BIGINT NOT NULL, to_full_name VARCHAR(20) NOT NULL,
      from_user_id BIGINT NOT NULL, from_character_id BIGINT NOT NULL, from_full_name VARCHAR(20) NOT NULL,
      title VARCHAR(100) NOT NULL, message TEXT NOT NULL, created_at DATETIME NOT NULL";
    $profileFields = [];
    foreach (Character::SHORT_FREE_FIELDS as $field) {
      $profileFields[] = $field . ' VARCHAR(20) NOT NULL';
    }
    foreach (Character::LONG_FREE_FIELDS as $field) {
      $profileFields[] = $field . ' TEXT NOT NULL';
    }
    return [
      'system_settings' => 'setting_name VARCHAR(64) PRIMARY KEY, setting_value VARCHAR(255) NOT NULL',
      'users' => "id $primaryKey, user_name VARCHAR(20) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL, $timestamps",
      'characters' => "id $primaryKey, user_id BIGINT NOT NULL, full_name VARCHAR(20) NOT NULL,
        color VARCHAR(7) NOT NULL, background_color VARCHAR(7) NOT NULL, image_file TEXT NOT NULL,
        gender VARCHAR(10) NOT NULL, species VARCHAR(10) NOT NULL, team VARCHAR(10) NOT NULL,
        job VARCHAR(10) NOT NULL, " . implode(', ', $profileFields) . ",
        comment VARCHAR(100) NOT NULL, url TEXT NOT NULL, detail TEXT NOT NULL, $timestamps",
      'information' => "id $primaryKey, title VARCHAR(100) NOT NULL, message TEXT NOT NULL, $timestamps",
      'letter_inbox' => $letterFields,
      'letter_outbox' => $letterFields . ', status VARCHAR(20) NOT NULL',
      'rooms' => "id $primaryKey, room_directory VARCHAR(255) NOT NULL UNIQUE,
        room_key CHAR(32) NOT NULL, state VARCHAR(16) NOT NULL,
        published INTEGER NOT NULL DEFAULT 0, display_order INTEGER NOT NULL DEFAULT 0, $timestamps",
      'entry_exit_history' => "id $primaryKey, room_id BIGINT NOT NULL, room_title TEXT NOT NULL,
        message TEXT NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP",
      'chat_log_files' => "id $primaryKey, room_id BIGINT NOT NULL, room_title TEXT NOT NULL,
        entry_key VARCHAR(100) NOT NULL, participants TEXT NOT NULL, file_name VARCHAR(255) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, UNIQUE (room_id, entry_key)",
    ];
  }

  protected function accountConnection(): PDO
  {
    return $this->connection('users');
  }

  // 名簿の作成とユーザー削除が重なっても、所有者のいない名簿を作らない。
  public function withLockedAccount(int $userId, callable $operation): mixed
  {
    $connection = $this->accountConnection();
    $users = $this->table('users');
    $characters = $this->table('characters');
    return $this->transaction($connection, function (PDO $connection) use ($users, $characters, $userId, $operation) {
      $lock = $connection->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
      $statement = $connection->prepare("SELECT id, user_name FROM $users WHERE id = ?$lock");
      $statement->execute([$userId]);
      $account = $statement->fetch();
      $statement->closeCursor();
      if (!$account) {
        throw new DomainException('ユーザーが存在しません。');
      }
      return $operation($connection, $account, $users, $characters, $lock);
    });
  }

  public function transaction(PDO $connection, callable $operation): mixed
  {
    $sqlite = $connection->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
    if ($sqlite) {
      $connection->exec('BEGIN IMMEDIATE');
    } else {
      $connection->beginTransaction();
    }
    try {
      $result = $operation($connection);
      $sqlite ? $connection->exec('COMMIT') : $connection->commit();
      return $result;
    } catch (Throwable $error) {
      if ($sqlite) {
        $connection->exec('ROLLBACK');
      } elseif ($connection->inTransaction()) {
        $connection->rollBack();
      }
      throw $error;
    }
  }
}
