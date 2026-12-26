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
  // PHP 8.6以降も従来どおり、入力の前後にある改ページ文字（\f）は残します。
  return trim(mb_substr($value, 0, $maxLength, 'UTF-8'), " \t\n\r\0\x0B");
}

// HTTPは同じPCから localhost を直接開いた場合だけ許可する。
function isDirectLocalhostRequest(array $server): bool
{
  $loopback = ['127.0.0.1', '::1'];
  if (!in_array($server['REMOTE_ADDR'] ?? '', $loopback, true)
      || !in_array($server['SERVER_ADDR'] ?? '', $loopback, true)) {
    return false;
  }

  // 転送ヘッダーの値を接続元の判定に使わない。
  foreach ($server as $key => $value) {
    if (str_starts_with($key, 'HTTP_X_FORWARDED_')
        || in_array($key, ['HTTP_FORWARDED', 'HTTP_X_FORWARDED', 'HTTP_X_REAL_IP', 'HTTP_VIA'], true)) {
      return false;
    }
  }

  $host = $server['HTTP_HOST'] ?? '';
  return preg_match('/\Alocalhost(?::([1-9][0-9]{0,4}))?\z/i', $host, $matches) === 1
    && (!isset($matches[1]) || (int) $matches[1] <= 65535);
}
