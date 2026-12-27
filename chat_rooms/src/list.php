<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
$auth->requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
$rooms = (new RoomsRepository($database))->getManagementOverview();
Template::page('ルーム管理', 'chat_rooms/templates/list', compact('rooms'));
