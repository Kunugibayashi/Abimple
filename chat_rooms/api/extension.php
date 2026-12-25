<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context] = openChatRoom($database);
header('Content-Type: application/json; charset=UTF-8');
try {
  [$characterId, $visitId] = RoomEntry::visit();
  $id = is_string($_GET['extension_id'] ?? null) ? $_GET['extension_id'] : '';
  $data = RoomAccess::forVisit($database, $auth, $characterId, $visitId, $id,
    static function (RoomContext $context, array $item) {
      if (!isset($item['action'])) {
        throw new DomainException('操作を確認できません。');
      }
      $result = RoomExtensions::load($item['action'], $context);
      $context->heartbeat();
      return $result;
    }, true, $context);
  echo json_encode(['code' => 0, 'errorMessage' => '', 'data' => $data], JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $error) {
  $status = $error instanceof DomainException ? 403 : ($error instanceof InvalidArgumentException ? 422 : 500);
  http_response_code($status);
  if ($status === 500) {
    $item = RoomExtensions::discover($context->directory)[$id ?? ''] ?? null;
    if ($item) {
      RoomExtensions::failure($context, $item, '', '更新処理失敗');
    }
  }
  $message = $status === 500 ? '拡張機能の処理に失敗しました。' : $error->getMessage();
  echo json_encode(['code' => 1, 'errorMessage' => $message], JSON_INVALID_UTF8_SUBSTITUTE);
}
