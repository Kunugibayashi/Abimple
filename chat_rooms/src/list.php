<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
$auth->requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
$rooms = (new RoomsRepository($database))->getManagementList();
Template::page('ルーム管理', 'chat_rooms/templates/list', compact('rooms'));
