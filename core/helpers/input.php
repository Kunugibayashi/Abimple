<?php
declare(strict_types=1);

function inputParam(string $key, int $maxLength, bool $normalizeNewlines = false): string
{
  $value = $_POST[$key] ?? '';
  if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || str_contains($value, "\0")) {
    return '';
  }
  if ($normalizeNewlines) {
    // フォーム送信時のCRLFを、入力欄と同じ1文字の改行にそろえる。
    $value = str_replace(["\r\n", "\r"], "\n", $value);
  }
  return trim(mb_substr($value, 0, $maxLength, 'UTF-8'));
}
