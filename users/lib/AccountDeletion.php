<?php
declare(strict_types=1);

final class AccountDeletion
{
  public static function canDelete(array $actor, array $account): bool
  {
    return !Administrator::isAdmin($account)
      && (Administrator::isAdmin($actor) || $actor['id'] === (int) $account['id']);
  }

  public static function execute(UserRepository $repository, array $actor, int $userId): void
  {
    CharacterFileDeletion::execute(static function (callable $stage) use ($repository, $actor, $userId) {
      $repository->deleteAccount($actor, $userId, $stage);
    });
  }
}
