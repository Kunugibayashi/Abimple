<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
$table = $database->table('chat_log_files');
$connection = $database->connection('chat_log_files');
$limit = max(1, PAGING_LIMIT);
$page = min(1000000, max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT)));
$offset = ($page - 1) * $limit;
$total = (int) $connection->query("SELECT COUNT(*) FROM $table")->fetchColumn();
$pageCount = (int) ceil($total / $limit);
ListNavigation::remember('archive', 'list', $page);
$records = $connection->query(
  "SELECT id, file_name, room_title, participants, created_at FROM $table ORDER BY id DESC LIMIT $limit OFFSET $offset"
)->fetchAll();
$user = $auth->currentUser();
$admin = $user && Administrator::isAdmin($user);
Template::page('ログ倉庫', 'chat_log_html/templates/list', compact('user', 'admin', 'records', 'page', 'pageCount', 'total'));
