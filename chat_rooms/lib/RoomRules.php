<?php
declare(strict_types=1);

// 各室の lib/ にコピーして編集できます。同じリクエストで別室の定義と競合しないようにします。
return new class
{
  public function canEnter(array $character, array $settings): bool
  {
    // このルームだけの所属などの条件を追加できます。
    return true;
  }

  public function canSetKeyword(int $type, ?array $user): bool
  {
    return true;
  }

  public function canView(array $settings, array $secret, RoomContext $context): bool
  {
    return true;
  }

  public function canUseExtension(string $id, array $character, array $settings): bool
  {
    return true;
  }

  public function canSpeak(array $character, array $settings): bool
  {
    return true;
  }
};
