<?php
declare(strict_types=1);

// 各ページの処理を始める前に、Abimple共通の準備を行います。
// サイト名やデータベースの接続先など、設置先ごとの設定は config.php で変更してください。

// ============================================================
// 1. PHPの基本設定とエラーの記録
// ============================================================
// 入力値や接続情報が画面やPHPの標準ログに残らないようにします。
// 例外の呼び出し履歴からも、関数に渡した引数を除きます。
ini_set('display_errors', '0');
ini_set('zend.exception_ignore_args', '1');
ini_set('log_errors', '0');

// 日時の表示とエラーの記録には日本時間を使います。
date_default_timezone_set('Asia/Tokyo');

// APP_ROOT はファイルを読み込む基準となる、本体の設置ディレクトリです。
// URLに使うパスは config.php の SITE_ROOT で指定します。
define('APP_ROOT', __DIR__);

// 設定ファイルの読み込み中に発生する警告も記録できるよう、先に登録します。
// 警告は日時、エラー番号、ファイル名、行番号だけを system_log/errors.log に残します。
set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
  if (error_reporting() & $severity) {
    error_log(date('c') . ' PHP ' . $severity . ' ' . basename($file) . ' ' . $line . PHP_EOL,
      3, APP_ROOT . '/system_log/errors.log');
  }
  return true;
}, E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE);


// ============================================================
// 2. サイト設定と共通処理の読み込み
// ============================================================
require APP_ROOT . '/config.php';

// HTML出力やURLの組み立て、フォーム入力の受け取り、接続元の判定に使います。
require APP_ROOT . '/core/helpers/output.php';
require APP_ROOT . '/core/helpers/input.php';

// ------------------------------------------------------------
// クラスの自動読み込み
// ------------------------------------------------------------
// クラスが初めて使われたとき、下記の順に「クラス名.php」を探します。
spl_autoload_register(static function (string $class): void {
  // クラス名は半角英字で始まり、半角英数字だけで構成されるものに限ります。
  if (!preg_match('/\A[A-Za-z][a-zA-Z0-9]*\z/', $class)) {
    return;
  }

  foreach ([
    'core/database', 'core/security', 'core/lib',
    'users/lib', 'users/repository',
    'characters/repository', 'characters/lib',
    'information/lib', 'information/repository',
    'letters/lib', 'letters/repository',
    'chat_rooms/lib', 'chat_rooms/repository'
  ] as $directory) {
    $file = APP_ROOT . '/' . $directory . '/' . $class . '.php';
    if (is_file($file)) {
      require_once $file;
      return;
    }
  }
});


// ============================================================
// 3. ブラウザーへの応答と接続の確認
// ============================================================
// 標準の出力はUTF-8のHTMLです。キャッシュへの保存とファイル形式の推測を禁止します。
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

// フレーム内での表示と、リンク先への参照元情報の送信は同一オリジンに限ります。
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

// ------------------------------------------------------------
// 処理を続けられない場合のエラー画面
// ------------------------------------------------------------
// 設置状態に関する例外には個別の案内を、それ以外の例外には共通の案内を表示します。
set_exception_handler(static function (Throwable $error): void {
  http_response_code(503);
  $message = $error instanceof InstallationException ? $error->getMessage()
    : '処理を完了できませんでした。DB接続設定と保存先の権限を確認してください。';

  // ログには日時、例外の種類、ファイル名、行番号だけを残します。
  error_log(date('c') . ' ' . get_class($error) . ' ' . basename($error->getFile())
    . ' ' . $error->getLine() . PHP_EOL, 3, APP_ROOT . '/system_log/errors.log');
  Template::render('templates/pages/error', ['message' => $message]);
});

// ------------------------------------------------------------
// HTTPSの確認
// ------------------------------------------------------------
// 同じPCからプロキシを通さず localhost に直接接続した場合だけ、HTTPを許可します。
// 条件を満たさない場合は、DBへの接続やセッションの開始前に処理を終了します。
$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!$secure && !isDirectLocalhostRequest($_SERVER)) {
  http_response_code(403);
  exit('HTTPSでアクセスしてください。');
}


// ============================================================
// 4. セッションとサイトへの入場確認
// ============================================================
// HTTPSと試験用のHTTPでセッションを分けます。未入場の場合はDBへの接続前に終了します。
Session::start($secure);
SiteAccess::check();


// ============================================================
// 5. データベースとログイン管理の準備
// ============================================================
// config.php の DB_DRIVER に従って SQLite または MySQL を使います。
$database = Database::connect(APP_ROOT);

// 新規設置時は必要なテーブルを作成します。
// 毎回、必須テーブルの有無を確認し、設置完了ファイル（core/db/installed.lock）の設置IDをDBと照合します。
(new Installation(APP_ROOT, $database))->start();

$auth = new Auth(new UserRepository($database));
