<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';
$user = $auth->requireUser();
[$characterId, $visitId] = RoomEntry::visit();
$data = $entries->operate($user, $characterId, $visitId, 'edit_list');
Room::render('edit_list', $data + compact('context', 'characterId', 'visitId'));
