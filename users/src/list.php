<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
$user = $auth->requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  Csrf::verify('user_search');
  $_SESSION['user_search'] = [inputParam('id', SEARCH_KEY_LIMIT), inputParam('user_name', SEARCH_KEY_LIMIT)];
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET, POST');
  http_response_code(405);
  exit;
} elseif (!isset($_GET['page'])) {
  unset($_SESSION['user_search']);
}
[$id, $name] = $_SESSION['user_search'] ?? ['', ''];
$page = $_SERVER['REQUEST_METHOD'] === 'POST' ? 1 : (filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
[$accounts, $total, $pageCount, $page] = (new UserRepository($database))->search($id, $name, $page);
Template::page('ユーザー一覧', 'users/templates/list', compact(
  'user', 'accounts', 'total', 'page', 'pageCount', 'id', 'name'
));
