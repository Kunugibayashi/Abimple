<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var array<string, array{name: string, admin_url?: string}> $installed */
/** @var array<int, array{id: int, full_name: string, last_seen_at: string}> $members */
/** @var array<int, array{entry_key: string, secret_type: int, ended_at: string}> $failures */
/** @var string $tokenName */
/** @var string $deckSnapshot */
/** @var string[] $errors */
/** @var string $success */
Template::render('templates/layouts/default', [
  'title' => 'ルーム管理', 'styles' => ['chat_rooms/rooms/' . $context->directory . '/css/admin.css'],
  'templatePath' => Room::template($context->directory, 'parts/settings'),
  'pageData' => compact('members', 'failures', 'context', 'settings', 'tokenName', 'deckSnapshot', 'errors', 'success', 'installed'),
]);
