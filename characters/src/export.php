<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
$user = $auth->requireUser();
session_write_close();
CharacterExport::download(new CharacterRepository($database), $user);
