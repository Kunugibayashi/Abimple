<?php
declare(strict_types=1);

final class Csrf
{
  public static function token(string $action): string
  {
    return $_SESSION[Session::CSRF_TOKENS][$action] ??= bin2hex(random_bytes(32));
  }

  public static function matches(string $action): bool
  {
    $actual = $_POST['token'] ?? null;
    $expected = $_SESSION[Session::CSRF_TOKENS][$action] ?? null;
    return $_SERVER['REQUEST_METHOD'] === 'POST' && is_string($actual) && is_string($expected)
      && hash_equals($expected, $actual);
  }

  public static function verify(string $action): void
  {
    if (!self::matches($action)) {
      http_response_code(403);
      Template::render('templates/pages/error', ['message' => '画面を開き直してから操作してください。']);
      exit;
    }
  }
}
