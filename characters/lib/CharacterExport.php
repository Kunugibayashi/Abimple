<?php
declare(strict_types=1);

final class CharacterExport
{
  private static function html(string $template, array $data): string
  {
    ob_start();
    try {
      Template::render('characters/templates/export/' . $template, $data);
      return ob_get_contents();
    } finally {
      ob_end_clean();
    }
  }

  public static function download(CharacterRepository $repository, array $user): void
  {
    $path = APP_ROOT . '/tmp/characters_' . bin2hex(random_bytes(16)) . '.zip';
    $archive = new ZipArchive();
    if ($archive->open($path, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
      throw new RuntimeException('ZIPを作成できません。');
    }
    try {
      $rows = [];
      $columns = array_filter(Character::fields(null), static fn(string $key) =>
        in_array($key, ['full_name', 'color', 'background_color', 'gender', 'species', 'team', 'job'], true)
        || in_array($key, Character::SHORT_FREE_FIELDS, true), ARRAY_FILTER_USE_KEY);
      // 持ち出すHTMLは、管理者の出力でも公開設定に従う。
      $fields = Character::fields(null);
      unset($fields['url']);
      foreach ($repository->all() as $character) {
        $id = (int) $character['id'];
        $rows[$id] = array_intersect_key($character, $columns + ['created_at' => true, 'updated_at' => true]);
        $html = self::html('character', compact('character', 'fields'));
        if (!$archive->addFromString($id . '.html', $html)) {
          throw new RuntimeException('名簿の出力に失敗しました。');
        }
      }
      SiteStyles::addToArchive($archive, 'characters');
      if (!$archive->addFromString('index.html', self::html('index', compact('columns', 'rows'))) || !$archive->close()) {
        throw new RuntimeException('ZIPを保存できません。');
      }
      $title = logFilePart(SITE_TITLE);
      $name = date('YmdHi') . '_' . $title . '_' . $user['user_name'] . '_CharacterData.zip';
      header('Content-Type: application/zip');
      header("Content-Disposition: attachment; filename=\"characters.zip\"; filename*=UTF-8''" . rawurlencode($name));
      header('Content-Length: ' . filesize($path));
      ignore_user_abort(true);
      readfile($path);
    } finally {
      unset($archive);
      if (is_file($path)) {
        unlink($path);
      }
    }
  }
}
