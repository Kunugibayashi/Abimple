<?php
declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('zend.exception_ignore_args', '1');
// PHPの標準ログに入力値や接続情報を含む警告本文を残さない。
ini_set('log_errors', '0');
date_default_timezone_set('Asia/Tokyo');
define('APP_ROOT', __DIR__);
set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
  if (error_reporting() & $severity) {
    error_log(date('c') . ' PHP ' . $severity . ' ' . basename($file) . ' ' . $line . PHP_EOL,
      3, APP_ROOT . '/system_log/errors.log');
  }
  return true;
}, E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE);
require APP_ROOT . '/config.php';
require APP_ROOT . '/core/helpers/output.php';
require APP_ROOT . '/core/helpers/input.php';

spl_autoload_register(static function (string $class): void {
  if (!preg_match('/\A[A-Za-z][a-zA-Z0-9]*\z/', $class)) {
    return;
  }
  foreach (['core/database', 'core/security', 'core/lib', 'users/lib', 'users/repository',
            'characters/repository', 'characters/lib', 'information/lib', 'information/repository',
            'letters/lib', 'letters/repository', 'chat_rooms/lib', 'chat_rooms/repository'] as $directory) {
    $file = APP_ROOT . '/' . $directory . '/' . $class . '.php';
    if (is_file($file)) {
      require_once $file;
      return;
    }
  }
});

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

set_exception_handler(static function (Throwable $error): void {
  http_response_code(503);
  $message = $error instanceof InstallationException ? $error->getMessage()
    : '処理を完了できませんでした。DB接続設定と保存先の権限を確認してください。';
  // 例外本文・引数・入力値は記録しない。
  error_log(date('c') . ' ' . get_class($error) . ' ' . basename($error->getFile())
    . ' ' . $error->getLine() . PHP_EOL, 3, APP_ROOT . '/system_log/errors.log');
  Template::render('templates/pages/error', ['message' => $message]);
});

$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!$secure && !isDirectLocalhostRequest($_SERVER)) {
  http_response_code(403);
  exit('HTTPSでアクセスしてください。');
}

$database = Database::connect(APP_ROOT);
(new Installation(APP_ROOT, $database))->start();
Session::start($secure);
$auth = new Auth(new UserRepository($database));
