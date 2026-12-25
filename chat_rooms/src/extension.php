<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context,, $entries] = openChatRoom($database);
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405);
  exit;
}
$user = $auth->requireUser();
[$characterId, $visitId] = RoomEntry::visit();
$id = is_string($_GET['extension_id'] ?? null) ? $_GET['extension_id'] : '';
$extensions = [RoomAccess::forVisit($database, $auth, $characterId, $visitId, $id,
  static function (RoomContext $context, array $item) {
    if (!isset($item['page'])) {
      throw new DomainException('専用画面はありません。');
    }
    $item['html'] = RoomExtensions::render($context, $item, 'page');
    return $item;
  }, false, $context)];
$data = $entries->operate($user, $characterId, $visitId, 'display');
if (!$data['canView']) {
  throw new DomainException('閲覧できません。');
}
Room::render('extension', $data + compact('context', 'extensions', 'characterId', 'visitId'));
