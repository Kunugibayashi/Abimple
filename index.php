<?php
declare(strict_types=1);

require_once __DIR__ . '/init.php';
Template::render('templates/layouts/index', ['user' => $auth->currentUser(), 'isAdminPage' => false]);
