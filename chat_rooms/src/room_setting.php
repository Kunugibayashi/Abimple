<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context, $repository] = openChatRoom($database);
$settings = $repository->freeSettings();
$tokenName = 'free_settings_' . $context->key;
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  Csrf::verify($tokenName);
  $changes = ['title' => inputParam('title', 101), 'guide' => inputParam('guide', 2001, true)];
  $errors = Room::validateDescription($changes);
  if (!$errors) {
    try {
      $settings = $repository->freeSettings($changes);
      $success = '更新が完了しました。';
    } catch (DomainException $error) {
      $errors[] = $error->getMessage();
    }
  }
}
$values = $changes ?? $settings;
$top = $repository->top(true);
$isAdmin = Administrator::isAdmin($auth->currentUser());
Room::render('room_setting', compact('isAdmin', 'top', 'settings', 'values', 'context', 'tokenName', 'errors', 'success'));
