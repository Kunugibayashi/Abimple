<?php
declare(strict_types=1);

final class SiteStyles
{
  public static function files(array $styles = []): array
  {
    return [
      'css/base.css',
      'css/themes/' . SITE_TEMPLATE . '.css',
      ...$styles,
      'css/responsive.css',
      'css/user_edit.css',
    ];
  }

  // 名簿と私書の出力では、HTMLから参照するCSSとZIPに同梱するCSSをそろえます。
  public static function addToArchive(ZipArchive $archive): void
  {
    foreach (self::files() as $file) {
      if (!$archive->addFile(APP_ROOT . '/' . $file, 'css/' . basename($file))) {
        throw new RuntimeException('出力用のCSSを保存できません。');
      }
    }
  }
}
