<?php
declare(strict_types=1);

final class CharacterValidator
{
  public static function read(array $fields, array $original): array
  {
    $values = [];
    $errors = [];
    foreach ($fields as $key => [$label, $limit]) {
      if (isset(CHARACTER_CHOICES[$key])) {
        $value = $_POST[$key] ?? '';
        $previous = $original[$key] ?? '';
        $options = array_map('strval', CHARACTER_CHOICES[$key][1]);
        if ($value !== '' && $value !== $previous &&
            (!is_string($value) || !in_array($value, $options, true) || mb_strlen($value) > $limit)) {
          $errors[] = $label . 'の選択内容が正しくありません。';
          $value = $previous;
        }
        $values[$key] = $value;
        continue;
      }
      $long = Character::isLongText($key);
      $value = inputParam($key, $long ? $limit + 1 : $limit);
      if ($long && mb_strlen($value) > $limit) {
        $errors[] = $label . "は最大 $limit 文字です。";
      }
      if ($key === 'full_name' && $value === '') {
        $errors[] = '名前を入力してください。';
      }
      if (in_array($key, ['color', 'background_color'], true)) {
        if ($value === '') {
          $value = $key === 'color' ? '#000000' : '#ffffff';
        }
        if (!preg_match('/\A#[0-9a-fA-F]{6}\z/', $value)) {
          $errors[] = $label . 'が正しくありません。';
        }
      }
      $values[$key] = $value;
    }
    return [$values, $errors];
  }
}
