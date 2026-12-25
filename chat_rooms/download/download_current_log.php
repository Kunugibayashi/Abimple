<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context,, $entries] = openChatRoom($database);
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
$user = $auth->requireUser();
[$characterId, $visitId] = RoomEntry::visit();
$data = $entries->operate($user, $characterId, $visitId, 'download');
ChatLogExport::download($context, $data['settings'], $data['logs'], 'current', $data['participants'], $data['character_name']);
