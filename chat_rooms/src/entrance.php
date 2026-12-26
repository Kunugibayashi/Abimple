<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
Template::page('チャットルーム一覧', 'chat_rooms/templates/entrance', [
  'isAdmin' => Administrator::isAdmin($auth->currentUser()),
  'rooms' => (new RoomsRepository($database))->getPublished(),
]);
