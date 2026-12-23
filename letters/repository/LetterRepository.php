<?php
declare(strict_types=1);

final class LetterRepository
{
  private readonly PDO $connection;
  private readonly string $inbox;
  private readonly string $outbox;

  public function __construct(private readonly DatabaseInterface $database)
  {
    $this->connection = $database->connection('letter_inbox');
    $this->inbox = $database->table('letter_inbox');
    $this->outbox = $database->table('letter_outbox');
  }

  public function deliver(array $letter): bool
  {
    $columns = 'to_user_id, to_character_id, to_full_name, from_user_id, from_character_id, from_full_name,
                title, message, created_at';
    $values = [$letter['to_user_id'], $letter['to_character_id'], $letter['to_full_name'],
      $letter['from_user_id'], $letter['from_character_id'], $letter['from_full_name'],
      $letter['title'], $letter['message'], gmdate('Y-m-d H:i:s')];
    $incoming = "INSERT INTO $this->inbox ($columns) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $outgoing = "INSERT INTO $this->outbox ($columns, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $isSaving = true;
    try {
      $this->database->transaction($this->connection, static function (PDO $connection) use (
        $incoming, $outgoing, $values, &$isSaving
      ) {
        $connection->prepare($incoming)->execute($values);
        $connection->prepare($outgoing)->execute([...$values, '送信済']);
        $isSaving = false;
      });
      return true;
    } catch (PDOException $error) {
      // 確定処理の結果が不明なときに送信記録を二重に作らない。
      if (!$isSaving) {
        throw $error;
      }
      $this->connection->prepare($outgoing)->execute([...$values, '送信エラー']);
      return false;
    }
  }

  private function getBox(bool $isInbox): array
  {
    return $isInbox ? [$this->inbox, 'to_user_id'] : [$this->outbox, 'from_user_id'];
  }

  public function getPersonal(bool $isInbox, int $userId, bool $withBody = false): Generator
  {
    [$table, $owner] = $this->getBox($isInbox);
    $columns = 'id, to_full_name, from_full_name, title, created_at';
    if (!$isInbox) {
      $columns .= ', status';
    }
    if ($withBody) {
      $columns .= ', message';
    }
    $statement = $this->connection->prepare("SELECT $columns FROM $table WHERE $owner = ? ORDER BY id DESC");
    $statement->execute([$userId]);
    while ($letter = $statement->fetch()) {
      yield $letter;
    }
  }

  public function find(bool $isInbox, int $id, array $user): ?array
  {
    [$table, $owner] = $this->getBox($isInbox);
    $sql = "SELECT * FROM $table WHERE id = ?";
    $parameters = [$id];
    if (!Administrator::isAdmin($user)) {
      $sql .= " AND $owner = ?";
      $parameters[] = $user['id'];
    }
    $statement = $this->connection->prepare($sql);
    $statement->execute($parameters);
    return $statement->fetch() ?: null;
  }

  public function delete(bool $isInbox, int $id, array $user): bool
  {
    [$table, $owner] = $this->getBox($isInbox);
    $sql = "DELETE FROM $table WHERE id = ?";
    $parameters = [$id];
    if (!Administrator::isAdmin($user)) {
      $sql .= " AND $owner = ?";
      $parameters[] = $user['id'];
    }
    $statement = $this->connection->prepare($sql);
    $statement->execute($parameters);
    return $statement->rowCount() === 1;
  }

  public function getRecent(?int $userId): array
  {
    $where = $userId === null ? '' : ' WHERE to_user_id = ?';
    $statement = $this->connection->prepare(
      "SELECT id, to_character_id, to_full_name, from_full_name, title, created_at
       FROM $this->inbox$where ORDER BY id DESC LIMIT 3"
    );
    $statement->execute($userId === null ? [] : [$userId]);
    return $statement->fetchAll();
  }

  public function getPublicList(int $page): array
  {
    $count = $this->connection->query("SELECT COUNT(DISTINCT to_character_id) FROM $this->inbox")->fetchColumn();
    $limit = max(1, PAGING_LIMIT);
    $offset = ($page - 1) * $limit;
    $statement = $this->connection->query(
      "SELECT id, to_character_id, to_full_name, from_full_name, title, created_at FROM $this->inbox
       WHERE id IN (SELECT MAX(id) FROM $this->inbox GROUP BY to_character_id)
       ORDER BY id DESC LIMIT $limit OFFSET $offset"
    );
    return [$statement->fetchAll(), (int) ceil($count / $limit), (int) $count];
  }

  public function getHistory(int $characterId): array
  {
    $statement = $this->connection->prepare(
      "SELECT id, to_full_name, from_full_name, title, message, created_at
       FROM $this->inbox WHERE to_character_id = ? ORDER BY id DESC"
    );
    $statement->execute([$characterId]);
    return $statement->fetchAll();
  }
}
