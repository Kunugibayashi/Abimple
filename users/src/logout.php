<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
$user = $auth->requireUser();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  Csrf::verify('logout');
  Session::end();
  $user = null;
}
Template::page('ログアウト', 'users/templates/logout', ['user' => $user]);
