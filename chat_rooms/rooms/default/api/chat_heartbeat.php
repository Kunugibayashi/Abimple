<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';
Chat::respond('heartbeat', $context, $auth, $entries);
