<?php
declare(strict_types=1);

final class InformationRepository
{
  private readonly PDO $connection;
  private readonly string $table;

  public function __construct(DatabaseInterface $database)
  {
    $this->connection = $database->connection('information');
    $this->table = $database->table('information');
  }

  public function getList(bool $recentOnly = false): array
  {
    $sql = "SELECT id, title, created_at FROM $this->table ORDER BY id DESC";
    return $this->connection->query($recentOnly ? $sql . ' LIMIT 3' : $sql)->fetchAll();
  }

  public function find(int $id): ?array
  {
    $statement = $this->connection->prepare("SELECT * FROM $this->table WHERE id = ?");
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
  }

  public function insert(string $title, string $message): int
  {
    $statement = $this->connection->prepare("INSERT INTO $this->table (title, message) VALUES (?, ?)");
    $statement->execute([$title, $message]);
    return (int) $this->connection->lastInsertId();
  }

  public function update(int $id, string $title, string $message): bool
  {
    $statement = $this->connection->prepare(
      "UPDATE $this->table SET title = ?, message = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?"
    );
    $statement->execute([$title, $message, $id]);
    // MySQLでは内容と更新時刻が同じ場合も更新件数が0になる。
    return $statement->rowCount() === 1 || $this->find($id) !== null;
  }

  public function delete(int $id): bool
  {
    $statement = $this->connection->prepare("DELETE FROM $this->table WHERE id = ?");
    $statement->execute([$id]);
    return $statement->rowCount() === 1;
  }
}
