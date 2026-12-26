<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context,, $entries] = openChatRoom($database);
$user = $auth->requireUser();
[$characterId, $visitId] = RoomEntry::visit();
$data = $entries->operate($user, $characterId, $visitId, 'edit_list');
$isAdmin = Administrator::isAdmin($user);
Room::render('edit_list', $data + compact('isAdmin', 'context', 'characterId', 'visitId'));
