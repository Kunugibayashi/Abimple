<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
$user = $auth->requireAdmin();
Template::render('templates/layouts/index', ['user' => $user, 'isAdminPage' => true]);
