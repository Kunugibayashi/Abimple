<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';
$top = $repository->top(true);
if (!$top) {
  header('Location: ' . $context->url('secret_top'));
  exit;
}
[$settings, $participants, $logs, $online] = $top;
$isAdmin = Administrator::isAdmin($auth->currentUser());
Room::render('room_top', compact('context', 'settings', 'participants', 'logs', 'online', 'isAdmin'));
