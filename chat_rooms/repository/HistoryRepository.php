<?php
declare(strict_types=1);

final class HistoryRepository
{
  public function __construct(private readonly DatabaseInterface $database)
  {
  }

  public function find(int $id): ?array
  {
    $table = $this->database->table('entry_exit_history');
    $statement = $this->database->connection('entry_exit_history')->prepare("SELECT * FROM $table WHERE id = ?");
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
  }

  public function delete(int $id): void
  {
    $table = $this->database->table('entry_exit_history');
    $statement = $this->database->connection('entry_exit_history')->prepare("DELETE FROM $table WHERE id = ?");
    $statement->execute([$id]);
    if ($statement->rowCount() !== 1) {
      throw new DomainException('履歴が見つかりません。');
    }
  }

  public function getRecent(): array
  {
    $table = $this->database->table('entry_exit_history');
    return $this->database->connection('entry_exit_history')->query(
      "SELECT id, room_title, message, created_at FROM $table ORDER BY id DESC LIMIT 100"
    )->fetchAll();
  }
}
