<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
Character::display($database, $auth, 'delete');
