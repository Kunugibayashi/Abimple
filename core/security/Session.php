<?php
declare(strict_types=1);

final class Session
{
  // ============================================================
  // セッション変数の構成（保存例）
  // ============================================================
  //
  // $_SESSION
  // ├─ site_access                       確認済みのサイト入場キーワードのハッシュ値
  // │  キーワード変更時は再入力が必要です。ユーザーのログアウト時も入場状態は残します。
  // │
  // ├─ user                              ログイン情報
  // │  ├─ id                             ユーザーID
  // │  └─ user_name                      ユーザー名
  // │
  // ├─ csrf_tokens                       不正送信防止トークン（一部抜粋）
  // │  ├─ site_access                    サイト入場キーワードの送信
  // │  ├─ character_search               名簿検索
  // │  ├─ room_abc_enter_0               入室
  // │  ├─ room_abc_watch_0               閲覧
  // │  ├─ room_abc_speak_15              発言
  // │  ├─ room_abc_speak_16              別キャラクターの発言
  // │  ├─ room_abc_heartbeat_15          ログ更新・入室維持
  // │  ├─ room_abc_edit_123_15           発言編集（ログID 123）
  // │  ├─ room_abc_dice_15               ダイス
  // │  ├─ room_abc_extension_battle_15   入室者による拡張機能の操作
  // │  ├─ extension_admin_abc_battle     拡張機能の管理設定更新（ルーム・機能別、入室不要）
  // │  ├─ room_abc_exit_15               退室
  // │  └─ room_settings_abc_force_exit_15  管理者による強制退室
  // │
  // ├─ previous_list                     一覧画面の戻り先
  // │  └─ characters                     機能名（名簿）
  // │     ├─ name                        画面名
  // │     └─ page                        ページ番号
  // │
  // ├─ user_search                       ユーザー検索条件
  // ├─ character_search                  名簿検索条件
  // │
  // ├─ room_entries                      入室情報
  // │  ├─ 25                             キャラクターID
  // │  │  ├─ room_id                     ルームID
  // │  │  ├─ room_key                    ルーム固有の識別キー
  // │  │  ├─ entry_key                   同じ会話の参加者が共有するキー
  // │  │  ├─ visit_key                   新たに入室するたびに発行するキー
  // │  │  └─ id                          入室記録ID
  // │  └─ 26                             別キャラクターの入室情報
  // │
  // ├─ room_keywords                     入室キーワードの確認情報
  // │  └─ abc → 3                        正しいキーワードを入力した時点の版番号
  // │     キーワードを設定・リセットするたびに、DBの版番号が1つ増えます。
  // │     DBの版番号が4になると、以前の確認（3）では閲覧できず、再入力が必要です。
  // │     キーワードそのものはセッションに保存しません。
  // │
  // ├─ room_viewers                      閲覧者数の集計に使用
  // │  └─ abc → 'jkl'                    ルームごとに発行する閲覧者識別キー
  // │     同じセッションで同じルームを複数のタブで開いても、同じキーを使うため1人と数えます。
  // │     直近60秒以内に通信があったキーを集計します。
  // │
  // └─ extensions                        拡張機能専用
  //    └─ abc                            ルームキー
  //       └─ battle                      拡張機能ID
  //          ├─ 25                       キャラクターID
  //          │  └─ target_id             拡張機能が設定する項目の例
  //          └─ 26                       別キャラクターの情報
  //
  // ※ abc はルームキー、15・16 は入室記録ID、25・26 はキャラクターIDの例です。
  // ※ 通常・自動・強制退室時は、対象の入室に紐づくトークンと拡張機能の情報を削除します。
  //    別のセッションで退室が確定した場合は、本人の次の入室確認時または再入室時に削除します。
  //    入室・閲覧用のトークン（末尾が 0）は残します。
  //
  // ============================================================
  // セッション変数の定義
  // ============================================================
  // 既存のログイン状態を引き継ぐため、定数の値は変更しません。

  public const SITE_ACCESS = 'site_access';
  public const USER = 'user';
  public const CSRF_TOKENS = 'csrf_tokens';
  public const PREVIOUS_LIST = 'previous_list';
  public const USER_SEARCH = 'user_search';
  public const CHARACTER_SEARCH = 'character_search';
  public const ROOM_ENTRIES = 'room_entries';
  public const ROOM_KEYWORDS = 'room_keywords';
  public const ROOM_VIEWERS = 'room_viewers';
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

  // ユーザーの切り替え時にはサイトへの入場確認だけを引き継ぎます。
  public static function clearUser(): void
  {
    $_SESSION = array_intersect_key($_SESSION, [self::SITE_ACCESS => true]);
    self::renew();
  }

  public static function end(): void
  {
    if (isset($_SESSION[self::SITE_ACCESS])) {
      self::clearUser();
      return;
    }
    $_SESSION = [];
    $parameters = session_get_cookie_params();
    unset($parameters['lifetime']);
    $parameters['expires'] = time() - 3600;
    setcookie(session_name(), '', $parameters);
    session_destroy();
  }
}
