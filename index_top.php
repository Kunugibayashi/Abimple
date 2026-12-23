<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
Template::page('サイトトップ', 'templates/pages/top', ['user' => $auth->currentUser()]);
