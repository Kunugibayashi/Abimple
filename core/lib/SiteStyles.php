<?php
declare(strict_types=1);

final class SiteStyles
{
  public static function files(array $styles): array
  {
    return ['css/base.css', 'css/layout.css', 'css/components.css', ...$styles,
      'css/themes/' . SITE_TEMPLATE . '/theme.css', 'css/responsive.css', 'assets/css/user_edit.css'];
  }

  public static function addToArchive(ZipArchive $archive, string $feature): void
  {
    foreach (self::files([$feature . '/css/' . $feature . '.css']) as $file) {
      if (!$archive->addFile(APP_ROOT . '/' . $file, 'css/' . basename($file))) {
        throw new RuntimeException('出力用のCSSを保存できません。');
      }
    }
  }
}
