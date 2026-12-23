<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
$name = $_GET['file'] ?? '';
CharacterImage::send(is_string($name) ? $name : '', CHARACTER_IMAGE_ENABLED ? null : $auth->currentUser());
