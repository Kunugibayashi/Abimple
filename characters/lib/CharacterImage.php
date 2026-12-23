<?php
declare(strict_types=1);

final class CharacterImage
{
  private const TYPES = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
  private const DIRECTORY = APP_ROOT . '/character_html/images/';

  public static function enabled(?array $user): bool
  {
    return CHARACTER_IMAGE_ENABLED || Administrator::isAdmin($user);
  }

  public static function receive(array $user): ?string
  {
    $image = $_FILES['image'] ?? null;
    if (!self::enabled($user) || !$image || $image['error'] === UPLOAD_ERR_NO_FILE) {
      return null;
    }
    $error = '画像のアップロードに失敗しました。形式とサイズを確認してください。';
    if ($image['error'] !== UPLOAD_ERR_OK || $image['size'] > CHARACTER_IMAGE_LIMIT ||
        !is_uploaded_file($image['tmp_name'])) {
      throw new DomainException($error);
    }
    $info = @getimagesize($image['tmp_name']);
    $extension = array_search($info['mime'] ?? '', self::TYPES, true);
    if (!$extension || !$info[0] || !$info[1] || !self::matchesSignature($image['tmp_name'], $extension)) {
      throw new DomainException($error);
    }
    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($image['tmp_name'], self::DIRECTORY . $name)) {
      throw new DomainException($error);
    }
    return $name;
  }

  private static function matchesSignature(string $path, string $extension): bool
  {
    $header = file_get_contents($path, false, null, 0, 16);
    if ($header === false) {
      return false;
    }
    return match ($extension) {
      'jpg' => str_starts_with($header, "\xff\xd8\xff"),
      'png' => str_starts_with($header, "\x89PNG\r\n\x1a\n") && substr($header, 12, 4) === 'IHDR',
      'gif' => in_array(substr($header, 0, 6), ['GIF87a', 'GIF89a'], true),
      'webp' => str_starts_with($header, 'RIFF') && substr($header, 8, 4) === 'WEBP',
      default => false,
    };
  }

  private static function exists(string $name): bool
  {
    return preg_match('/\A[0-9a-f]{32}\.(?:jpg|png|webp|gif)\z/', $name) === 1
      && is_file(self::DIRECTORY . $name);
  }

  public static function remove(string $name): void
  {
    if (self::exists($name) && !unlink(self::DIRECTORY . $name)) {
      throw new DomainException('画像の削除に失敗しました。');
    }
  }

  public static function send(string $name, ?array $user): void
  {
    if (!self::enabled($user) || !self::exists($name)) {
      http_response_code(404);
      return;
    }
    header('Content-Type: ' . self::TYPES[pathinfo($name, PATHINFO_EXTENSION)]);
    readfile(self::DIRECTORY . $name);
  }
}
