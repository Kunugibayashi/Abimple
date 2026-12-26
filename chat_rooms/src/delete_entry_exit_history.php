<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
$auth->requireAdmin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$history = new HistoryRepository($database);
$record = $id ? $history->find($id) : null;
if (!$record) {
  http_response_code(404);
  Template::render('templates/pages/error', ['message' => '履歴が見つかりません。']);
  exit;
}
$tokenName = 'delete_history_' . $id;
$success = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  Csrf::verify($tokenName);
  try {
    $history->delete($id);
    $success = '削除しました。';
    unset($_SESSION[Session::CSRF_TOKENS][$tokenName]);
  } catch (DomainException $error) {
    $errors[] = $error->getMessage();
  }
}
Template::page('入退室履歴の削除', 'chat_rooms/templates/delete_entry_exit_history',
  compact('record', 'tokenName', 'success', 'errors'));
