<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context,, $entries] = openChatRoom($database);
Chat::respond('recipients', $context, $auth, $entries);
