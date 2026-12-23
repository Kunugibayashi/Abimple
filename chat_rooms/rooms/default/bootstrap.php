<?php
declare(strict_types=1);

require dirname(__DIR__, 3) . '/bootstrap.php';
$context = RoomContext::open($database, __DIR__);
require_once __DIR__ . '/lib/Room.php';
require_once __DIR__ . '/lib/RoomRules.php';
require_once __DIR__ . '/repository/RoomRepository.php';
$repository = new RoomRepository($context);
require_once __DIR__ . '/lib/RoomEntry.php';
require_once __DIR__ . '/repository/EntryRepository.php';
require_once __DIR__ . '/repository/ChatLogRepository.php';
require_once __DIR__ . '/repository/OnlineRepository.php';
require_once __DIR__ . '/lib/Chat.php';
require_once __DIR__ . '/lib/Dice.php';
require_once __DIR__ . '/lib/Omikuji.php';
require_once __DIR__ . '/lib/Deck.php';
require_once __DIR__ . '/repository/GameRepository.php';
$entries = new EntryRepository($context);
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
