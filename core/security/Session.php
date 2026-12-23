<?php
declare(strict_types=1);

final class Session
{
  public static function start(bool $secure): void
  {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    // localhost の HTTP 試験では HTTPS のセッションCookieを上書きしない。
    $name = 'Abimple' . substr(hash('sha256', APP_ROOT), 0, 16);
    session_name($secure ? $name : $name . 'Local');
    session_set_cookie_params([
      'path' => siteUrl(''),
      'secure' => $secure,
      'httponly' => true,
      'samesite' => 'Lax',
    ]);
    if (!session_start()) {
      throw new RuntimeException('セッションを開始できません。');
    }
  }

  public static function renew(): void
  {
    if (!session_regenerate_id(true)) {
      throw new RuntimeException('セッションを更新できません。');
    }
    unset($_SESSION['csrf_tokens']);
  }

  public static function end(): void
  {
    $_SESSION = [];
    $parameters = session_get_cookie_params();
    unset($parameters['lifetime']);
    $parameters['expires'] = time() - 3600;
    setcookie(session_name(), '', $parameters);
    session_destroy();
  }
}
