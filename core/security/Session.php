<?php
declare(strict_types=1);

final class Session
{
  // 本体で使用する $_SESSION のキー。既存のログイン状態を引き継ぐため、値は変更しません。
  public const USER = 'user';                         // ログイン中のユーザー
  public const CSRF_TOKENS = 'csrf_tokens';           // 操作ごとの不正送信防止トークン
  public const PREVIOUS_LIST = 'previous_list';       // 一覧画面の戻り先とページ番号
  public const USER_SEARCH = 'user_search';           // ユーザーの検索条件
  public const CHARACTER_SEARCH = 'character_search'; // 名簿の検索条件

  // チャットルーム
  public const ROOM_ENTRIES = 'room_entries';   // キャラクターごとの入室記録
  public const ROOM_KEYWORDS = 'room_keywords'; // ルームごとのキーワード確認状態
  public const ROOM_VIEWERS = 'room_viewers';   // ルームごとの閲覧者識別情報

  // 拡張機能専用。ルームキー → 拡張機能ID → キャラクターID → 項目名の順に保存します。
  public const EXTENSIONS = 'extensions';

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
    unset($_SESSION[self::CSRF_TOKENS]);
  }

  // 拡張機能を指定しない場合は、退室するキャラクターの全拡張機能を対象にします。
  public static function clearExtensions(string $roomKey, int $characterId, ?string $extensionId = null): void
  {
    $ids = $extensionId === null ? array_keys($_SESSION[self::EXTENSIONS][$roomKey] ?? []) : [$extensionId];
    foreach ($ids as $id) {
      unset($_SESSION[self::EXTENSIONS][$roomKey][$id][$characterId]);
      if (empty($_SESSION[self::EXTENSIONS][$roomKey][$id])) {
        unset($_SESSION[self::EXTENSIONS][$roomKey][$id]);
      }
    }
    if (empty($_SESSION[self::EXTENSIONS][$roomKey])) {
      unset($_SESSION[self::EXTENSIONS][$roomKey]);
    }
    if (empty($_SESSION[self::EXTENSIONS])) {
      unset($_SESSION[self::EXTENSIONS]);
    }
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
