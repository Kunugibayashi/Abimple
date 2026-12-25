<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
$user = $auth->requireUser();
$account = (new UserRepository($database))->getProfile($user['id']);
Template::page('ユーザー管理', 'users/templates/my_list', compact('account'));
