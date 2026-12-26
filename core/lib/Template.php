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
      'styles' => [],
    ]);
  }
}
