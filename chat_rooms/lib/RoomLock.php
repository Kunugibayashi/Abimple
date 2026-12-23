<?php
declare(strict_types=1);

final class RoomLock
{
  // ロックファイルは移動・削除するルームの外に置く。0は台帳の変更専用。
  public static function acquire(int $id, bool $exclusive)
  {
    $handle = fopen(APP_ROOT . '/chat_rooms/tmp/room_' . $id . '.lock', 'c');
    if (!$handle || !flock($handle, $exclusive ? LOCK_EX : LOCK_SH)) {
      throw new RuntimeException('ルームの処理を開始できません。');
    }
    return $handle;
  }

  public static function exclusive(string $scope, int $id, callable $operation): mixed
  {
    if (!in_array($scope, ['character', 'user', 'operation'], true) || $id < 1) {
      throw new InvalidArgumentException('ロック対象が不正です。');
    }
    $handle = fopen(APP_ROOT . '/chat_rooms/tmp/' . $scope . '_' . $id . '.lock', 'c');
    if (!$handle || !flock($handle, LOCK_EX)) {
      throw new RuntimeException('ルームの操作を開始できません。');
    }
    try {
      return $operation();
    } finally {
      fclose($handle);
    }
  }

  public static function shared(int $id, callable $operation): mixed
  {
    $handle = self::acquire($id, false);
    try {
      return $operation();
    } finally {
      fclose($handle);
    }
  }

  public static function manage(int $id, callable $operation): mixed
  {
    $room = $id ? self::acquire($id, true) : null;
    try {
      $registry = self::acquire(0, true);
      try {
        return $operation();
      } finally {
        fclose($registry);
      }
    } finally {
      if ($room) {
        fclose($room);
      }
    }
  }
}
