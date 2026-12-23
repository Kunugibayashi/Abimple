<?php
declare(strict_types=1);

final class TableName
{
  public static function validate(string $name): string
  {
    if (preg_match('/\A[a-z0-9]+(?:_[a-z0-9]+)*\z/', $name) !== 1) {
      throw new InstallationException('DBの接頭辞・識別名・テーブル名の書式を確認してください。');
    }
    return $name;
  }

  public static function mysql(string $prefix, string $name, ?int $roomId = null, ?string $extensionId = null): string
  {
    $fullName = self::validate($prefix) . '__';
    if ($roomId !== null) {
      if ($roomId < 1) {
        throw new InvalidArgumentException('ルームIDが不正です。');
      }
      $fullName .= 'room_' . $roomId . '_';
    }
    if ($extensionId !== null) {
      if ($roomId === null) {
        throw new InvalidArgumentException('ルームIDが必要です。');
      }
      $fullName .= 'ext_' . self::validate($extensionId) . '__';
    }
    $fullName .= self::validate($name);
    if (strlen($fullName) > 64) {
      throw new InstallationException('MySQLのテーブル名が64文字を超えます。接頭辞や識別名を短くしてください。');
    }
    return $fullName;
  }
}
