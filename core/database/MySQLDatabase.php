<?php
declare(strict_types=1);

final class MySQLDatabase extends Database
{
  // PHP 8.4以降はドライバー固有の定数を使い、8.3では従来のPDO定数を使います。
  private const ATTR_MULTI_STATEMENTS = PHP_VERSION_ID >= 80400
    ? Pdo\Mysql::ATTR_MULTI_STATEMENTS : PDO::MYSQL_ATTR_MULTI_STATEMENTS;

  private PDO $connection;

  public function __construct()
  {
    TableName::validate(DB_TABLE_PREFIX);
    if (DB_NAME === '' || DB_USER === '' || DB_HOST === '' || str_contains(DB_NAME . DB_HOST, ';')) {
      throw new InstallationException('config.php のMySQL接続設定を確認してください。');
    }
    foreach (array_keys(self::TABLES) as $name) {
      $this->table($name);
    }
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $this->connection = new PDO($dsn, DB_USER, DB_PASSWORD, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
      self::ATTR_MULTI_STATEMENTS => false,
    ]);
    $this->connection->exec("SET time_zone = '+00:00'");
  }

  public function connection(string $name): PDO
  {
    return $this->connection;
  }

  public function table(string $name): string
  {
    return '`' . TableName::mysql(DB_TABLE_PREFIX, $name) . '`';
  }

  public function readRoomTable(int $roomId, string $directory, string $name): array
  {
    $table = TableName::mysql(DB_TABLE_PREFIX, $name, $roomId);
    return [$this->connection, "`$table`"];
  }

  public function hasExistingData(): bool
  {
    // LIKEのワイルドカードとして解釈せず、区切りまで照合する。
    $prefix = DB_TABLE_PREFIX . '__';
    try {
      $tables = $this->connection->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $error) {
      throw new InstallationException('MySQLの既存テーブルを確認できないため、設置を中止しました。', 0, $error);
    }
    foreach ($tables as $table) {
      if (str_starts_with($table, $prefix)) {
        return true;
      }
    }
    return false;
  }

  public function createTables(): void
  {
    $queries = [];
    foreach ($this->definitions(true) as $name => $columns) {
      $queries[] = 'CREATE TABLE ' . $this->table($name)
        . " ($columns) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin";
    }
    foreach ($queries as $query) {
      $this->connection->exec($query);
    }
  }

  public function verifyTables(): void
  {
    $names = array_map(fn($name) => TableName::mysql(DB_TABLE_PREFIX, $name), array_keys(self::TABLES));
    $parameters = implode(',', array_fill(0, count($names), '?'));
    $statement = $this->connection->prepare(
      "SELECT TABLE_NAME FROM information_schema.TABLES
       WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE' AND TABLE_NAME IN ($parameters)"
    );
    $statement->execute($names);
    if (array_diff($names, $statement->fetchAll(PDO::FETCH_COLUMN))) {
      throw new InstallationException('MySQLの必須テーブルが不足しています。接続先と接頭辞を確認してください。');
    }
  }
}
