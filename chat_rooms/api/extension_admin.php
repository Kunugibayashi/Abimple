<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context] = openChatRoom($database);
ExtensionPages::handle($context, $auth, 'admin_action');
