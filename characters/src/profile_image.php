<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
$name = $_GET['file'] ?? '';
CharacterImage::send(is_string($name) ? $name : '', CHARACTER_IMAGE_ENABLED ? null : $auth->currentUser());
