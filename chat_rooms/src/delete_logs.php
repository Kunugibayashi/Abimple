<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context, $repository] = openChatRoom($database);
$auth->requireAdmin();
$tokenName = 'delete_room_logs_' . $context->key;
$confirmed = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($confirmed) {
  Csrf::verify($tokenName);
  unset($_SESSION[Session::CSRF_TOKENS][$tokenName]);
}
$settings = $repository->clearLogs($confirmed);
Template::page('ルーム内のログを全件削除', Room::template($context->directory, 'delete_logs'),
  compact('settings', 'context', 'confirmed', 'tokenName'));
