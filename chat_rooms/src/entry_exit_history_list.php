<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
Template::page('チャットルーム入退室履歴', 'chat_rooms/templates/history', [
  'isAdmin' => Administrator::isAdmin($auth->currentUser()),
  'records' => (new HistoryRepository($database))->getRecent(),
]);
