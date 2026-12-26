<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
$auth->requireAdmin();
$warehouse = new LogWarehouse($database);
$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$action = 'archive_delete_' . $id;
$record = $warehouse->find($id);
$message = $record ? '' : LogWarehouse::NOT_FOUND_MESSAGE;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  Csrf::verify($action);
  $message = $warehouse->delete($id);
  unset($_SESSION[Session::CSRF_TOKENS][$action]);
}
Template::page('ログ削除', 'chat_log_html/templates/delete', compact('action', 'record', 'message'));
