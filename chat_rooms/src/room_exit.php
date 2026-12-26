<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context, $repository, $entries] = openChatRoom($database);
$user = $auth->requireUser();
[$characterId, $visitId] = RoomEntry::visit();
Csrf::verify(RoomEntry::token($context, 'exit', $visitId));
$result = $entries->operate($user, $characterId, $visitId, 'exit', ['announce' => ($_POST['announce'] ?? '') === '1']);
$exitType = (int) $result['exit_type'];
unset($_SESSION[Session::ROOM_ENTRIES][$characterId]);
if (!array_filter($_SESSION[Session::ROOM_ENTRIES], static fn(array $record) => $record['room_key'] === $context->key)) {
  unset($_SESSION[Session::ROOM_KEYWORDS][$context->key]);
}
$notice = $entries->notice();
// 退室確定後の閲覧権限で取得する。最終処理の再試行待ちでも退室結果は表示する。
try {
  $top = $repository->top(true);
} catch (DomainException $error) {
  $top = null;
}
Room::render('room_exit', compact('exitType', 'context', 'notice', 'top'));
