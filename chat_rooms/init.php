<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';

// 一覧や作成画面ではルームを開かない。対象が必要な入口だけが呼び出す。
/** @return array{RoomContext, RoomRepository, EntryRepository} */
function openChatRoom(DatabaseInterface $database): array
{
  $id = $_GET['room_id'] ?? '';
  $context = RoomContext::open($database, is_string($id) ? $id : '');
  set_exception_handler(static function (Throwable $error) use ($context): void {
    if (!$error instanceof DomainException) {
      error_log(date('c') . ' room=' . $context->id . ' ' . get_class($error) . ' ' . basename($error->getFile())
        . ' ' . $error->getLine() . PHP_EOL, 3, APP_ROOT . '/system_log/errors.log');
    }
    http_response_code($error instanceof DomainException ? 403 : 503);
    Template::render('templates/pages/error', [
      'message' => $error instanceof DomainException ? $error->getMessage() : 'ルームでの処理に失敗しました。',
    ]);
  });
  return [$context, new RoomRepository($context), new EntryRepository($context)];
}
