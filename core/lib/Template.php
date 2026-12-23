<?php
declare(strict_types=1);

final class Template
{
  public static function render(string $template, array $data = []): void
  {
    extract($data, EXTR_SKIP);
    require APP_ROOT . '/' . $template . '.tpl.php';
  }

  public static function page(string $title, string $template, array $data = []): void
  {
    self::render('templates/layouts/default', [
      'title' => $title,
      'templatePath' => $template,
      'pageData' => $data,
      'styles' => match (true) {
        str_starts_with($template, 'characters/') => ['characters/css/characters.css'],
        str_starts_with($template, 'information/') => ['information/css/information.css'],
        str_starts_with($template, 'letters/') => ['letters/css/letters.css'],
        str_starts_with($template, 'chat_rooms/') => ['chat_rooms/css/rooms.css'],
        $template === 'templates/pages/top' => [
          'information/css/information.css', 'letters/css/letters.css', 'chat_rooms/css/rooms.css', 'css/top.css',
        ],
        default => [],
      },
    ]);
  }
}
