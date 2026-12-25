<?php
declare(strict_types=1);

require_once __DIR__ . '/init.php';
$user = $auth->requireAdmin();
Template::render('templates/layouts/index', ['user' => $user, 'isAdminPage' => true]);
