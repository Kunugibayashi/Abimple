<?php
declare(strict_types=1);

final class SQLiteDatabase extends Database
{
  // PHP 8.4以降はドライバー固有の定数を使い、8.3では従来のPDO定数を使います。
  public const ATTR_OPEN_FLAGS = PHP_VERSION_ID >= 80400 ? Pdo\Sqlite::ATTR_OPEN_FLAGS : PDO::SQLITE_ATTR_OPEN_FLAGS;
  public const OPEN_READWRITE = PHP_VERSION_ID >= 80400 ? Pdo\Sqlite::OPEN_READWRITE : PDO::SQLITE_OPEN_READWRITE;
  private const OPEN_READONLY = PHP_VERSION_ID >= 80400 ? Pdo\Sqlite::OPEN_READONLY : PDO::SQLITE_OPEN_READONLY;
  private const OPEN_CREATE = PHP_VERSION_ID >= 80400 ? Pdo\Sqlite::OPEN_CREATE : PDO::SQLITE_OPEN_CREATE;

  private array $connections = [];

  public function __construct(private readonly string $root)
  {
  }

  private function path(string $name): string
  {
    if (!isset(self::TABLES[$name])) {
      throw new LogicException('未登録のテーブルです。');
    }
    // 受信・送信を同じ接続で確定できるように、二つの表を一つのファイルに置く。
    $file = self::TABLES[$name] === 'letters' ? 'letters' : $name;
    return $this->root . '/' . self::TABLES[$name] . '/db/' . $file . '.db';
  }

  public function readRoomTable(int $roomId, string $directory, string $name): array
  {
    $table = $this->table($name);
    $room = $this->root . '/chat_rooms/rooms/' . $directory;
    $path = $room . '/db/' . $name . '.db';
    if (!RoomDirectory::isValid($directory) || !is_file($path)
        || is_link($room) || is_link($room . '/db') || is_link($path)) {
      throw new RuntimeException('ルームの保存先を確認してください。');
    }
    $connection = new PDO('sqlite:' . $path, null, null, [
      self::ATTR_OPEN_FLAGS => self::OPEN_READONLY,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_TIMEOUT => 5,
    ]);
    return [$connection, $table];
  }

  public function hasExistingData(): bool
  {
    foreach (['core/db', 'users/db', 'characters/db', 'information/db', 'letters/db',
              'chat_rooms/db', 'chat_rooms/rooms'] as $folder) {
      $path = $this->root . '/' . $folder;
      if (!is_dir($path)) {
        if ($folder === 'chat_rooms/rooms' && !file_exists($path)) {
          continue;
        }
        throw new InstallationException('SQLiteの保存先を確認できません。');
      }
      $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
      foreach ($files as $file) {
        if (preg_match('/\.db(?:-journal|-wal|-shm)?$/i', $file->getFilename())) {
          return true;
        }
      }
    }
    return false;
  }

  private function open(string $name, bool $create): PDO
  {
    $path = $this->path($name);
    $flags = self::OPEN_READWRITE;
    if ($create) {
      $flags |= self::OPEN_CREATE;
    } elseif (!is_file($path)) {
      throw new InstallationException('SQLiteの必須DBファイルがありません。設置先を確認してください。');
    }
    $connection = new PDO('sqlite:' . $path, null, null, [
      self::ATTR_OPEN_FLAGS => $flags,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_TIMEOUT => 5,
    ]);
    if ($create) {
      $connection->exec('PRAGMA journal_mode = DELETE');
    }
    return $connection;
  }

  protected function accountConnection(): PDO
  {
    // DELETEジャーナルの2ファイルを同じBEGIN IMMEDIATEで更新する。
    $connection = $this->open('users', false);
    $path = $this->path('characters');
    if (!is_file($path)) {
      throw new InstallationException('名簿のDBファイルがありません。');
    }
    $statement = $connection->prepare('ATTACH DATABASE ? AS roster');
    $statement->execute([$path]);
    return $connection;
  }

  public function createTables(): void
  {
    foreach ($this->definitions(false) as $name => $columns) {
      $connection = $this->connections[$this->path($name)] ??= $this->open($name, true);
      $connection->exec("CREATE TABLE " . $this->table($name) . " ($columns)");
    }
  }

  public function verifyTables(): void
  {
    foreach (self::TABLES as $name => $folder) {
      $statement = $this->connection($name)->prepare("SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = ?");
      $statement->execute([$name]);
      if (!$statement->fetchColumn()) {
        throw new InstallationException('SQLiteの必須テーブルが不足しています。');
      }
    }
  }

  public function table(string $name): string
  {
    return '"' . TableName::validate($name) . '"';
  }

  public function connection(string $name): PDO
  {
    return $this->connections[$this->path($name)] ??= $this->open($name, false);
  }
}
