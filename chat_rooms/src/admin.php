<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context, $repository, $entries] = openChatRoom($database);
$auth->requireAdmin();
$settings = $repository->settings(true);
$tokenName = 'room_settings_' . $context->key;
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $operation = $_POST['operation'] ?? 'save';
  if ($operation === 'preview') {
    Csrf::verify($tokenName);
    $rows = json_decode(inputParam('rows', 100000), true);
    if (!is_array($rows) || !array_is_list($rows) || array_filter($rows, static fn($row) => !is_string($row))) {
      http_response_code(400);
      exit;
    }
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(implode("\n", array_map([Room::class, 'gameText'], $rows)), JSON_THROW_ON_ERROR);
    exit;
  }
  if ($operation === 'force_exit' || $operation === 'retry') {
    $target = inputParam('target', 64);
    Csrf::verify($tokenName . '_' . $operation . '_' . $target);
    try {
      if ($operation === 'force_exit') {
        $entries->forceExit((int) $target);
        $success = '対象の入室を解除しました。' . $entries->notice();
      } else {
        $lifecycle = RoomLifecycle::forRoom($context);
        $lifecycle->retry($target);
        $success = $lifecycle->notice ?: '再処理が完了しました。';
      }
    } catch (DomainException $error) {
      $errors[] = $error->getMessage();
    }
  } else {
    Csrf::verify($tokenName);
    $originalDeck = inputParam('deck_snapshot', 65);
    foreach (Room::fields() as $key => $limit) {
      $settings[$key] = array_key_exists($key, $_POST)
        ? inputParam($key, $limit + 1, true) : (string) $settings[$key];
    }
    $errors = Room::validate($context, $settings);
    if (!$errors) {
      try {
        foreach (['omikuji_1_text', 'omikuji_2_text', 'omikuji_3_text'] as $key) {
          $items = array_map('trim', explode(',', $settings[$key]));
          $formatted = implode(",\n", $items);
          $settings[$key] = mb_strlen($formatted) <= 10000 ? $formatted : implode(',', $items);
        }
        $settings['deck_text'] = implode(",\n", $context->implementation('Deck')->cards($settings['deck_text'], true));
        if (mb_strlen($settings['deck_text']) > 10000) {
          throw new InvalidArgumentException('山札は開示状態の印と区切りを含めて10000文字以内にしてください。');
        }
        $repository->save($settings, $originalDeck);
        $settings = $repository->settings(true);
        $success = '更新が完了しました。';
      } catch (InvalidArgumentException | DomainException $error) {
        $errors[] = $error->getMessage();
      }
    }
  }
}
// 管理画面のある拡張機能だけに、対象ルームの設定画面へのリンクを付ける。
$installed = RoomExtensions::discover($context->directory);
foreach ($installed as $id => $item) {
  if (isset($item['admin'])) {
    $installed[$id]['admin_url'] = ExtensionPages::url($context, $item['id'], 'admin');
  }
}
$deckSnapshot = $errors && isset($originalDeck) ? $originalDeck : hash('sha256', $settings['deck_text']);
Room::render('admin', $entries->management() + compact('context', 'settings', 'tokenName', 'success', 'errors', 'deckSnapshot', 'installed'));
