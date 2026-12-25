<?php
declare(strict_types=1);

final class RoomFactory
{
  public const ROOT = APP_ROOT . '/chat_rooms/rooms/';

  public static function temporary(string $key): string
  {
    if (!preg_match('/\A[0-9a-f]{32}\z/', $key)) {
      throw new DomainException('作業ディレクトリを確認できません。');
    }
    return APP_ROOT . '/chat_rooms/tmp/room_' . $key;
  }

  public static function checkLayout(string $directory): void
  {
    foreach (['lib', 'templates', 'css', 'images', 'extensions', 'db', 'db/extensions'] as $name) {
      if (!is_dir($directory . '/' . $name)) {
        throw new DomainException('ルームのひな形の構成を確認してください。');
      }
    }
    foreach (['src', 'api', 'download', 'repository', 'js', 'init.php'] as $name) {
      if (file_exists($directory . '/' . $name)) {
        throw new DomainException('ひな形にチャット共通のファイルを置くことはできません。');
      }
    }
    foreach (['init.php', 'src/room_top.php', 'api/chat.php', 'download/download_current_log.php'] as $file) {
      if (!is_readable(dirname(__DIR__) . '/' . $file)) {
        throw new DomainException('チャットの共通ファイルを確認してください。');
      }
    }
    if (!is_file($directory . '/db/extensions/.htaccess')) {
      throw new DomainException('拡張機能のDB保存先を確認してください。');
    }
    foreach (['lib', 'templates', 'extensions', 'db'] as $name) {
      $file = $directory . '/' . $name . '/.htaccess';
      if (!is_file($file) || !preg_match('/^\s*Require\s+all\s+denied\s*$/mi', (string) file_get_contents($file))) {
        throw new DomainException('ひな形の保護設定を確認してください。');
      }
    }
  }

  public static function copy(string $source, string $destination): void
  {
    if (!is_dir($source) || is_link($source) || !mkdir($destination, 0755)) {
      throw new DomainException('ルームのひな形を複製できません。');
    }
    foreach (new FilesystemIterator($source) as $file) {
      $target = $destination . '/' . $file->getFilename();
      if ($file->isLink() || preg_match('/\.(?:db(?:-.*)?|lock)$/iD', $file->getFilename())) {
        throw new DomainException('ひな形にリンクや使用中のDBを含めることはできません。');
      }
      if ($file->isDir()) {
        self::copy($file->getPathname(), $target);
      } elseif (!$file->isFile() || !copy($file->getPathname(), $target)) {
        throw new DomainException('ルームのファイルを複製できません。');
      }
    }
  }

  public static function discard(string $key): void
  {
    $path = self::temporary($key);
    if (!file_exists($path) && !is_link($path)) {
      return;
    }
    $message = 'ルームの削除に失敗しました。保存先の権限を確認して再度削除してください。';
    if (!is_dir($path) || is_link($path) || realpath(dirname($path)) !== realpath(APP_ROOT . '/chat_rooms') . DIRECTORY_SEPARATOR . 'tmp') {
      throw new DomainException($message);
    }
    $files = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($files as $file) {
      if ($file->isLink() || !($file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname()))) {
        throw new DomainException($message);
      }
    }
    unset($files);
    if (!rmdir($path)) {
      throw new DomainException($message);
    }
  }

  public static function move(string $source, string $target, string $message): void
  {
    clearstatcache();
    if (file_exists($target) || is_link($target) || !is_dir($source) || is_link($source) || !rename($source, $target)) {
      throw new DomainException($message);
    }
    clearstatcache();
  }

  public static function renameRoom(string $from, string $to, string $key): void
  {
    $message = 'ルーム名の変更に失敗しました。保存先を確認してください。';
    if (strcasecmp($from, $to) === 0 && is_dir($to) && realpath($from) === realpath($to)) {
      // 大文字・小文字を区別しないファイルシステムでは一時名を経由する。
      $temporary = self::temporary($key);
      self::move($from, $temporary, $message);
      try {
        self::move($temporary, $to, $message);
      } catch (Throwable $error) {
        self::move($temporary, $from, $message);
        throw $error;
      }
    } else {
      self::move($from, $to, $message);
    }
  }
}
