<?php
declare(strict_types=1);

final class ChatParticipants
{
  public static function current(PDO $connection, string $table): array
  {
    return $connection->query(
      "SELECT character_id, full_name, color, background_color FROM $table ORDER BY id DESC"
    )->fetchAll();
  }

  // 従来の会話にはキャラクターIDと名前だけが保存されている。
  public static function snapshot(string $json): array
  {
    $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
    if (isset($data['members'])) {
      return $data;
    }
    $members = [];
    foreach ($data as $id => $name) {
      // 旧形式には入室順がないため、新しい入室IDとは別のキーで末尾に残す。
      $members[-(int) $id] = ['character_id' => $id, 'full_name' => $name];
    }
    return compact('members');
  }
}
