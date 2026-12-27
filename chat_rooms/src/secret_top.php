<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context, $repository] = openChatRoom($database);
$settings = $repository->settings();
if ($settings['secret_type'] === 0) {
  // 公開ルームでも、独自の閲覧条件を満たさない場合はトップとの転送を繰り返さない。
  if (!$repository->top(false, false)) {
    throw new DomainException('このルームを閲覧する権限がありません。');
  }
  header('Location: ' . $context->url('room_top'));
  exit;
}
$user = $auth->currentUser();
$canSet = RoomAccess::canSetKeyword($context, $settings['secret_type'], $user);
$tokenName = 'room_keyword_' . $context->key;
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  Csrf::verify($tokenName);
  $setting = ($_POST['operation'] ?? '') === 'set';
  try {
    $revision = $repository->keyword(inputParam('keyword', 21), $setting, $user);
    if ($setting) {
      unset($_SESSION[Session::ROOM_KEYWORDS][$context->key]);
      $success = '入室キーワードを設定しました。もう一度入力して確認してください。';
    } else {
      $_SESSION[Session::ROOM_KEYWORDS][$context->key] = $revision;
      header('Location: ' . $context->url('room_top'), true, 303);
      exit;
    }
  } catch (DomainException $error) {
    $errors[] = $error->getMessage();
  }
}
$participantCount = $repository->participantCount();
Room::render('secret_top', compact('participantCount', 'context', 'settings', 'canSet', 'tokenName', 'errors', 'success'));
