<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
$user = $auth->requireUser();
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
  header('Allow: GET, POST');
  http_response_code(405);
  exit;
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$isAdmin = Administrator::isAdmin($user);
if (!$id || (!$isAdmin && $id !== $user['id'])) {
  http_response_code(403);
  Template::render('templates/pages/error', ['message' => 'このユーザーは削除できません。']);
  exit;
}
$tokenName = 'delete_user_' . $id;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  Csrf::verify($tokenName);
}
$repository = new UserRepository($database);
$account = $repository->getProfile($id);
if (!$account || !AccountDeletion::canDelete($user, $account)) {
  http_response_code($account ? 403 : 404);
  Template::render('templates/pages/error', [
    'message' => $account ? '管理ユーザーは削除できません。' : 'ユーザーが存在しません。',
  ]);
  exit;
}
$page = max(1, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
$back = $isAdmin ? 'list.php?page=' . $page : 'my_list.php';
$success = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    AccountDeletion::execute($repository, $user, $id);
    if (!$isAdmin) {
      Session::end();
    }
    $success = 'ユーザーを削除しました。';
  } catch (DomainException $error) {
    $errors[] = $error->getMessage();
  }
}
Template::page('ユーザー削除', 'users/templates/delete', compact(
  'account', 'isAdmin', 'back', 'tokenName', 'success', 'errors'
));
