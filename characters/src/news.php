<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405);
  exit;
}
Template::render('characters/templates/news', [
  'characters' => (new CharacterRepository($database))->recent(),
  'fields' => Character::fields($auth->currentUser()),
]);
