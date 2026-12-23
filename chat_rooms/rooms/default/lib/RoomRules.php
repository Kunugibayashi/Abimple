<?php
declare(strict_types=1);

final class RoomRules
{
  public static function canEnter(array $character, array $settings): bool
  {
    // このルームだけの所属などの条件を追加できます。
    return true;
  }

  public static function canSetKeyword(int $type, ?array $user): bool
  {
    return $type === 1 || ($type === 2 && Administrator::isAdmin($user));
  }

  public static function canView(array $settings, array $secret, RoomContext $context): bool
  {
    return $settings['secret_type'] === 0 || ($secret['keyword_hash'] !== ''
      && ($_SESSION['room_keywords'][$context->key] ?? null) === (int) $secret['revision']);
  }

  public static function canUseExtension(string $id, array $character, array $settings): bool
  {
    return true;
  }

  public static function canSpeak(array $character, array $settings): bool
  {
    return true;
  }
}
