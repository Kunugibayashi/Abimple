<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context,, $entries] = openChatRoom($database);
$user = $auth->requireUser();
[$characterId, $visitId] = RoomEntry::visit();
$data = $entries->operate($user, $characterId, $visitId, 'display');
$data['extensions'] = $data['canView'] ? RoomExtensions::panels($context, $user, $characterId, $visitId) : [];
Room::render('room_chat', $data + compact('context', 'characterId', 'visitId'));
