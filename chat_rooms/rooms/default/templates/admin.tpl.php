<?php
Template::render('templates/layouts/default', [
  'title' => 'ルーム管理', 'styles' => ['chat_rooms/rooms/' . $context->directory . '/css/admin.css'],
  'templatePath' => 'chat_rooms/rooms/' . $context->directory . '/templates/parts/settings',
  'pageData' => compact('members', 'failures', 'context', 'settings', 'tokenName', 'deckSnapshot', 'errors', 'success'),
]);
