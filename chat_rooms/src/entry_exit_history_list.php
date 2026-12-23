<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
Template::page('チャットルーム入退室履歴', 'chat_rooms/templates/history', [
  'isAdmin' => Administrator::isAdmin($auth->currentUser()),
  'records' => (new HistoryRepository($database))->getRecent(),
]);
