<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
Template::page('チャットルーム一覧', 'chat_rooms/templates/entrance', [
  'rooms' => (new RoomsRepository($database))->getPublished(),
]);
