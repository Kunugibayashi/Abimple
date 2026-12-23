<?php
declare(strict_types=1);

final class Administrator
{
  public static function isAdmin(?array $user): bool
  {
    return $user !== null && ADMIN_USERNAME !== '' && $user['user_name'] === ADMIN_USERNAME;
  }
}
