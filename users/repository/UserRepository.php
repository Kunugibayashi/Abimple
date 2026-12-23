<?php
declare(strict_types=1);

final class UserRepository
{
  private readonly PDO $connection;
  private readonly string $table;

  public function __construct(private readonly DatabaseInterface $database)
  {
    $this->connection = $database->connection('users');
    $this->table = $database->table('users');
  }

  public function findByName(string $name): ?array
  {
    $statement = $this->connection->prepare("SELECT id, user_name, password_hash FROM $this->table WHERE user_name = ?");
    $statement->execute([$name]);
    return $statement->fetch() ?: null;
  }

  public function getProfile(int $id): ?array
  {
    $statement = $this->connection->prepare("SELECT id, user_name, created_at, updated_at FROM $this->table WHERE id = ?");
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
  }

  public function search(string $id, string $name, int $page): array
  {
    $where = " WHERE id LIKE ? ESCAPE '!' AND LOWER(user_name) LIKE LOWER(?) ESCAPE '!'";
    $id = '%' . str_replace('!', '!!', $id) . '%';
    $name = '%' . str_replace('!', '!!', $name) . '%';
    $count = $this->connection->prepare("SELECT COUNT(*) FROM $this->table$where");
    $count->execute([$id, $name]);
    $total = (int) $count->fetchColumn();
    $limit = max(1, PAGING_LIMIT);
    $pageCount = (int) ceil($total / $limit);
    $page = max(1, min($page, $pageCount));
    $offset = ($page - 1) * $limit;
    $statement = $this->connection->prepare(
      "SELECT id, user_name, created_at, updated_at FROM $this->table$where
        ORDER BY updated_at DESC, id DESC LIMIT $limit OFFSET $offset"
    );
    $statement->execute([$id, $name]);
    return [$statement->fetchAll(), $total, $pageCount, $page];
  }

  public function deleteAccount(array $actor, int $userId, callable $stageFiles): void
  {
    $this->database->withLockedAccount($userId, static function (
      PDO $connection, array $account, string $users, string $characters, string $lock
    ) use ($actor, $userId, $stageFiles) {
      if (!AccountDeletion::canDelete($actor, $account)) {
        throw new DomainException('このユーザーは削除できません。');
      }
      $profiles = $connection->prepare("SELECT id, image_file FROM $characters WHERE user_id = ?$lock");
      $profiles->execute([$userId]);
      $rows = $profiles->fetchAll();
      $statement = $connection->prepare("DELETE FROM $characters WHERE user_id = ?");
      $statement->execute([$userId]);
      $statement = $connection->prepare("DELETE FROM $users WHERE id = ? AND user_name = ?");
      $statement->execute([$userId, $account['user_name']]);
      if ($statement->rowCount() !== 1) {
        throw new DomainException('ユーザーが変更されました。一覧をご確認ください。');
      }
      $stageFiles($rows);
    });
  }

  public function register(string $name, string $password): bool
  {
    $statement = $this->connection->prepare("INSERT INTO $this->table (user_name, password_hash) VALUES (?, ?)");
    try {
      $statement->execute([$name, password_hash($password, PASSWORD_DEFAULT)]);
      return true;
    } catch (PDOException $error) {
      // 同じ名前で登録操作が重なった場合も一方だけを確定する。
      if ($error->getCode() === '23000' && $this->findByName($name)) {
        return false;
      }
      throw $error;
    }
  }
}
