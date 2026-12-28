<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context, $repository] = openChatRoom($database);
$top = $repository->top(true);
if (!$top) {
  header('Location: ' . $context->url('secret_top'));
  exit;
}
[$settings, $participants, $logs, $online] = $top;
$user = $auth->currentUser();
$isAdmin = Administrator::isAdmin($user);
$installed = RoomExtensions::discover($context->directory);
$headerLinks = ExtensionPages::getTopHeaderLinks($context, $user, $installed);
$extensions = ExtensionPages::getTopPanels($context, $settings, $user, $installed);
Room::render('room_top', compact('context', 'settings', 'participants', 'logs', 'online', 'isAdmin', 'installed', 'headerLinks', 'extensions'));
