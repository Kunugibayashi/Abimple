<?php
declare(strict_types=1);

final class ExtensionStorage
{
  // schema/{sqlite,mysql}/tables.php は [表名 => [列名 => 列定義]] を返す。
  public static function prepare(RoomContext $room, array $item): array
  {
    return $room->storage->prepareExtension($room->directory, $item);
  }

  // 入室中と最終退室時で共通。テーブル作成は必ず更新トランザクションの前に済ませる。
  public static function prepareTables(DatabaseInterface $database, int $roomId, string $directory, array $item): array
  {
    $schema = 'schema/' . DB_DRIVER . '/tables.php';
    if (!is_dir($item['root'] . '/schema')) {
      return [];
    }
    $definitions = RoomExtensions::load(RoomExtensions::file($item['root'], $schema, '.php'));
    $id = $item['id'];
    $mysql = DB_DRIVER === 'mysql';
    $tables = [];
    foreach ($definitions as $table => $columns) {
      $table = TableName::validate((string) $table);
      if (!$columns || !is_array($columns)) {
        throw new RuntimeException();
      }
      $name = $mysql ? TableName::mysql(DB_TABLE_PREFIX, $table, $roomId, $id) : $table;
      $parts = [];
      $types = [];
      foreach ($columns as $column => $definition) {
        $column = TableName::validate((string) $column);
        if (!is_string($definition) || !preg_match('/^([a-z]+(?:\(\d+(?:,\d+)?\))?)/i', $definition, $match)
            || strpbrk($definition, ";\0") !== false) {
          throw new RuntimeException();
        }
        $parts[] = "`$column` $definition";
        $types[$column] = strtolower($match[1]);
      }
      $tables[$table] = ['name' => $name, 'columns' => implode(', ', $parts), 'types' => $types];
    }
    if (!$tables) {
      return [];
    }
    if ($mysql) {
      $connection = $database->connection('rooms');
    } else {
      $path = self::path($directory, $id);
      $connection = new PDO('sqlite:' . $path);
      if ($connection->query('PRAGMA journal_mode')->fetchColumn() !== 'delete') {
        throw new RuntimeException();
      }
    }
    $missing = [];
    $names = [];
    foreach ($tables as $table => $details) {
      $name = $details['name'];
      $sqlName = "`$name`";
      $names[$table] = $mysql ? $sqlName : "`extension_$id`." . $sqlName;
      if ($mysql) {
        $query = $connection->prepare('SELECT COLUMN_NAME, COLUMN_TYPE FROM information_schema.COLUMNS
          WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION');
        $query->execute([$name]);
        $actual = $query->fetchAll(PDO::FETCH_KEY_PAIR);
        if ($actual) {
          $engine = $connection->prepare('SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?');
          $engine->execute([$name]);
          if ($engine->fetchColumn() !== 'InnoDB') {
            throw new RuntimeException();
          }
        }
      } else {
        $actual = array_column($connection->query("PRAGMA table_info($sqlName)")->fetchAll(PDO::FETCH_ASSOC), 'type', 'name');
      }
      if (!$actual) {
        $missing[$sqlName] = $details['columns'];
      } else {
        foreach ($details['types'] as $column => $type) {
          $stored = strtolower(explode(' ', $actual[$column] ?? '')[0]);
          // MySQL 5.7 が BIGINT に付ける表示幅は、型の比較から除く。
          if ($mysql && $type === 'bigint' && preg_match('/^bigint[(][0-9]+[)]$/D', $stored)) {
            $stored = 'bigint';
          }
          if ($stored !== ($mysql && $type === 'integer' ? 'int' : $type)) {
            throw new RuntimeException('既存の拡張テーブルを使用できません。');
          }
        }
      }
    }
    foreach ($missing as $name => $columns) {
      $connection->exec("CREATE TABLE IF NOT EXISTS $name ($columns)" . ($mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : ''));
    }
    return $names;
  }

  public static function path(string $directory, string $id): string
  {
    $folder = APP_ROOT . '/chat_rooms/rooms/' . $directory . '/db/extensions';
    $file = $folder . '/' . TableName::validate($id) . '.db';
    if (!is_dir($folder) || is_link($folder) || is_link($file)) {
      throw new RuntimeException();
    }
    return $file;
  }
}
