<?php
declare(strict_types=1);

require_once __DIR__ . '/init.php';
Template::page('サイトトップ', 'templates/pages/top', ['user' => $auth->currentUser()]);
