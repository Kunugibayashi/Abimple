<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
RoomForm::display($database, $auth, 'signup');
