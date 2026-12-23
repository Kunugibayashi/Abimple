<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
$user = $auth->requireUser();
session_write_close();
CharacterExport::download(new CharacterRepository($database), $user);
