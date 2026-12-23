<?php
declare(strict_types=1);

final class CharacterRepository
{
  private readonly PDO $connection;
  private readonly string $table;

  public function __construct(private readonly DatabaseInterface $database)
  {
    $this->connection = $database->connection('characters');
    $this->table = $database->table('characters');
  }

  public function find(int $id): ?array
  {
    $statement = $this->connection->prepare("SELECT * FROM $this->table WHERE id = ?");
    $statement->execute([$id]);
    $rows = $statement->fetchAll();
    if (count($rows) > 1) {
      throw new DomainException('名簿データに不備があります。');
    }
    return $rows[0] ?? null;
  }

  public function getSenders(int $userId): array
  {
    $statement = $this->connection->prepare("SELECT id, full_name FROM $this->table WHERE user_id = ? ORDER BY id");
    $statement->execute([$userId]);
    return $statement->fetchAll(PDO::FETCH_KEY_PAIR);
  }

  public function all(): Generator
  {
    $statement = $this->connection->query("SELECT * FROM $this->table ORDER BY updated_at DESC, id DESC");
    while ($character = $statement->fetch()) {
      yield $character;
    }
  }

  public function recent(): array
  {
    return $this->connection->query(
      "SELECT id, full_name, comment, updated_at FROM $this->table ORDER BY updated_at DESC, id DESC LIMIT 3"
    )->fetchAll();
  }

  public function ownerNames(array $ids): array
  {
    if (!$ids) {
      return [];
    }
    $table = $this->database->table('users');
    $parameters = implode(', ', array_fill(0, count($ids), '?'));
    $statement = $this->database->connection('users')->prepare(
      "SELECT id, user_name FROM $table WHERE id IN ($parameters)"
    );
    $statement->execute($ids);
    return $statement->fetchAll(PDO::FETCH_KEY_PAIR);
  }

  private static function partialMatch(string $key): string
  {
    $column = TableName::validate($key);
    // MySQLの表は大文字小文字を区別する。検索時だけ英字の大小をそろえ、数値IDも文字列として比較する。
    if (DB_DRIVER === 'mysql') {
      return "LOWER(CAST($column AS CHAR CHARACTER SET utf8mb4)) COLLATE utf8mb4_bin LIKE LOWER(?) ESCAPE ''";
    }
    return "$column LIKE ?";
  }

  public function search(?int $owner, array $criteria, int $page): array
  {
    $filters = [];
    $parameters = [];
    if ($owner !== null) {
      $filters[] = 'user_id = ?';
      $parameters[] = $owner;
    }
    // SQLiteではユーザーと名簿を別のDBファイルに保存する。
    if (($criteria['user_name'] ?? '') !== '') {
      $table = $this->database->table('users');
      $owners = $this->database->connection('users')->prepare("SELECT id FROM $table WHERE " . self::partialMatch('user_name'));
      $owners->execute(['%' . $criteria['user_name'] . '%']);
      $ids = array_map('intval', $owners->fetchAll(PDO::FETCH_COLUMN));
      if (!$ids) {
        return [[], 0, 0];
      }
      $filters[] = 'user_id IN (' . implode(', ', $ids) . ')';
    }
    foreach (['id', 'user_id', ...array_keys(CHARACTER_FIELDS)] as $key) {
      $value = $criteria[$key] ?? '';
      if ($value === '') {
        continue;
      }
      $filters[] = self::partialMatch($key);
      $parameters[] = '%' . $value . '%';
    }
    $where = $filters ? ' WHERE ' . implode(' AND ', $filters) : '';
    if ($owner !== null) {
      $statement = $this->connection->prepare("SELECT * FROM $this->table$where ORDER BY id ASC");
      $statement->execute($parameters);
      $rows = $statement->fetchAll();
      return [$rows, 1, count($rows)];
    }
    $count = $this->connection->prepare("SELECT COUNT(*) FROM $this->table$where");
    $count->execute($parameters);
    $limit = max(1, PAGING_LIMIT);
    $total = (int) $count->fetchColumn();
    $pageCount = (int) ceil($total / $limit);
    $offset = ($page - 1) * $limit;
    $statement = $this->connection->prepare("SELECT * FROM $this->table$where ORDER BY updated_at DESC, id DESC LIMIT $limit OFFSET $offset");
    $statement->execute($parameters);
    return [$statement->fetchAll(), $pageCount, $total];
  }

  public function insert(int $userId, array $values): int
  {
    $fields = ['user_id' => $userId, 'image_file' => $values['image_file'] ?? ''];
    foreach (CHARACTER_FIELDS as $key => $field) {
      $fields[TableName::validate($key)] = $values[$key] ?? '';
    }
    $columns = implode(', ', array_keys($fields));
    $parameters = implode(', ', array_fill(0, count($fields), '?'));
    return $this->database->withLockedAccount($userId, function (PDO $connection) use ($columns, $parameters, $fields) {
      $statement = $connection->prepare("INSERT INTO $this->table ($columns) VALUES ($parameters)");
      $statement->execute(array_values($fields));
      return (int) $connection->lastInsertId();
    });
  }

  public function update(int $id, int $owner, array $values, string $oldImage): void
  {
    $values = array_intersect_key($values, CHARACTER_FIELDS + ['image_file' => true]);
    $assignments = array_map(fn($key) => TableName::validate($key) . ' = ?', array_keys($values));
    $assignments[] = 'updated_at = CURRENT_TIMESTAMP';
    $statement = $this->connection->prepare(
      "UPDATE $this->table SET " . implode(', ', $assignments) . ' WHERE id = ? AND user_id = ? AND image_file = ?'
    );
    $statement->execute([...array_values($values), $id, $owner, $oldImage]);
    if ($statement->rowCount() === 0) {
      // MySQLでは値が変化しない更新も0件になる。
      $current = $this->find($id);
      if (!$current || $current['image_file'] !== $oldImage || (int) $current['user_id'] !== $owner) {
        throw new DomainException('名簿が変更されました。再度開き直してください。');
      }
    }
  }

  public function delete(int $id, int $owner, string $oldImage): void
  {
    $statement = $this->connection->prepare("DELETE FROM $this->table WHERE id = ? AND user_id = ? AND image_file = ?");
    $statement->execute([$id, $owner, $oldImage]);
    if ($statement->rowCount() !== 1) {
      throw new DomainException('名簿が変更または削除されました。再度開き直してください。');
    }
  }
}
