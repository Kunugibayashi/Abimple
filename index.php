<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
Template::render('templates/layouts/index', ['user' => $auth->currentUser(), 'isAdminPage' => false]);
