<?php
declare(strict_types=1);

final class RoomDirectory
{
  public static function isValid(string $directory): bool
  {
    return preg_match('/\A[A-Za-z0-9_]+\z/', $directory) === 1 && strcasecmp($directory, 'default') !== 0;
  }
}
