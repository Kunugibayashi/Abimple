<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
Letter::display($database, $auth, 'outbox_my_list');
