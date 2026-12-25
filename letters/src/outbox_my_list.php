<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
Letter::display($database, $auth, 'outbox_my_list');
