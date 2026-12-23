<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';
$auth->requireAdmin();
$tokenName = 'delete_room_logs_' . $context->key;
$confirmed = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($confirmed) {
  Csrf::verify($tokenName);
  unset($_SESSION['csrf_tokens'][$tokenName]);
}
$settings = $repository->clearLogs($confirmed);
Template::page('ルーム内のログを全件削除', 'chat_rooms/rooms/' . $context->directory . '/templates/delete_logs',
  compact('settings', 'context', 'confirmed', 'tokenName'));
