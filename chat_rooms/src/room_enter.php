<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context, $repository, $entries] = openChatRoom($database);
$user = $auth->currentUser();
$tokenName = RoomEntry::token($context, 'enter', 0);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $auth->requireUser();
  Csrf::verify($tokenName);
  try {
    $characterId = filter_input(INPUT_POST, 'character_id', FILTER_VALIDATE_INT);
    $entry = $entries->enter($user, $characterId ?: 0, RoomEntry::values());
    $context->remember($entry);
    header('Location: ' . $context->visitUrl('room_chat', $entry), true, 303);
    exit;
  } catch (DomainException $error) {
    $errors[] = $error->getMessage();
  }
}
$top = $repository->top(true);
if (!$top) {
  header('Location: ' . $context->url('secret_top'));
  exit;
}
[$settings] = $top;
$characters = $user ? RoomEntry::options($database, $user['id']) : [];
[$here, $elsewhere] = $user ? RoomEntry::activeNames($context, $user['id']) : [[], []];
Room::render('room_enter', compact('user', 'here', 'elsewhere', 'context', 'characters', 'settings', 'top', 'tokenName', 'errors'));
