<?php
declare(strict_types=1);

final class OnlineRepository
{
  public static function observe(PDO $connection, array $tables, RoomContext $context): ?int
  {
    if (CHAT_ROOM_SHOW_ONLINE !== 1) {
      return null;
    }
    // 同じセッションの複数タブは1人。入室期限とは独立して直近60秒を集計する。
    $key = $_SESSION[Session::ROOM_VIEWERS][$context->key] ??= bin2hex(random_bytes(16));
    $table = $tables['chat_onlines'];
    $connection->prepare("DELETE FROM $table WHERE last_seen_at < ?")
      ->execute([gmdate('Y-m-d H:i:s', time() - 60)]);
    $upsert = DB_DRIVER === 'mysql' ? 'ON DUPLICATE KEY UPDATE' : 'ON CONFLICT(viewer_key) DO UPDATE SET';
    $connection->prepare("INSERT INTO $table (viewer_key) VALUES (?) $upsert last_seen_at = CURRENT_TIMESTAMP")
      ->execute([$key]);
    return (int) $connection->query("SELECT COUNT(*) FROM $table")->fetchColumn();
  }
}
