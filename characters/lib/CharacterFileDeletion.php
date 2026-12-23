<?php
declare(strict_types=1);

final class CharacterFileDeletion
{
  public static function execute(callable $operation): void
  {
    // DBの確定までは非公開の一時ディレクトリに退避し、失敗した場合は元に戻す。
    $staged = [];
    try {
      $operation(static function (array $profiles) use (&$staged) {
        foreach ($profiles as $profile) {
          $directory = APP_ROOT . '/character_html/';
          $paths = [$directory . (int) $profile['id'] . '.html'];
          if (preg_match('/\A[0-9a-f]{32}\.(?:jpg|png|webp|gif)\z/', $profile['image_file'])) {
            $paths[] = $directory . 'images/' . $profile['image_file'];
          }
          foreach ($paths as $path) {
            if (!file_exists($path) && !is_link($path)) {
              continue;
            }
            $temporary = APP_ROOT . '/tmp/' . bin2hex(random_bytes(16)) . '.tmp';
            if (!is_file($path) || is_link($path) || !rename($path, $temporary)) {
              throw new DomainException('名簿ファイルを削除できないため、削除を中止しました。');
            }
            $staged[$path] = $temporary;
          }
        }
      });
    } catch (Throwable $error) {
      foreach ($staged as $path => $temporary) {
        if (!rename($temporary, $path)) {
          self::reportFileError();
        }
      }
      throw $error;
    }
    foreach ($staged as $temporary) {
      if (!unlink($temporary)) {
        self::reportFileError();
      }
    }
  }

  private static function reportFileError(): void
  {
    error_log(date('c') . " 名簿・ユーザー削除時の一時ファイルを確認してください。\n", 3, APP_ROOT . '/system_log/errors.log');
  }
}
