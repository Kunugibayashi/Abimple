<?php
declare(strict_types=1);

final class LetterValidator
{
  public static function validate(int $senderId, array $senders, string $title, string $message): array
  {
    $errors = [];
    if (!$senderId) {
      $errors[] = '差出人を選択してください。';
    } elseif (!isset($senders[$senderId])) {
      $errors[] = '自分の名簿から差出人を選択してください。';
    }
    if ($title === '') {
      $errors[] = 'タイトルを入力してください。';
    }
    if ($message === '') {
      $errors[] = 'メッセージを入力してください。';
    }
    return $errors;
  }
}
