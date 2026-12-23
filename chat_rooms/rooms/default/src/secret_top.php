<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';
$settings = $repository->settings();
if ($settings['secret_type'] === 0) {
  header('Location: ' . $context->url('room_top'));
  exit;
}
$user = $auth->currentUser();
$canSet = RoomRules::canSetKeyword($settings['secret_type'], $user);
$tokenName = 'room_keyword_' . $context->key;
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  Csrf::verify($tokenName);
  $setting = ($_POST['operation'] ?? '') === 'set';
  try {
    $revision = $repository->keyword(inputParam('keyword', 21), $setting, $user);
    if ($setting) {
      unset($_SESSION['room_keywords'][$context->key]);
      $success = '入室キーワードを設定しました。もう一度入力して確認してください。';
    } else {
      $_SESSION['room_keywords'][$context->key] = $revision;
      header('Location: ' . $context->url('room_top'), true, 303);
      exit;
    }
  } catch (DomainException $error) {
    $errors[] = $error->getMessage();
  }
}
$participantCount = $repository->participantCount();
Room::render('secret_top', compact('participantCount', 'context', 'settings', 'canSet', 'tokenName', 'errors', 'success'));
