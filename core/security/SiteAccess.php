<?php
declare(strict_types=1);

final class SiteAccess
{
  // 各画面・APIの処理を始める前に、サイトへの入場を確認します。
  public static function check(): void
  {
    if (SITE_KEYWORD === '') {
      unset($_SESSION[Session::SITE_ACCESS]);
      return;
    }

    // キーワードを変更すると以前の確認は無効になります。入力した文字列は保存しません。
    $version = hash('sha256', SITE_KEYWORD);
    if (($_SESSION[Session::SITE_ACCESS] ?? null) === $version) {
      return;
    }
    unset($_SESSION[Session::SITE_ACCESS]);

    // 通信中にキーワードが変わった場合も、入室維持や発言を実行しません。
    $script = realpath($_SERVER['SCRIPT_FILENAME']);
    if ($script && dirname($script) === APP_ROOT . DIRECTORY_SEPARATOR . 'chat_rooms' . DIRECTORY_SEPARATOR . 'api') {
      http_response_code(403);
      header('Content-Type: application/json; charset=UTF-8');
      echo json_encode(['code' => 1, 'errorMessage' => 'サイトトップから入場キーワードを入力してください。']);
      exit;
    }

    // 入場フォームは必ずサイトトップに送信します。入場前に送られた他の操作は再実行しません。
    $errors = [];
    $isTop = $script === APP_ROOT . DIRECTORY_SEPARATOR . 'index.php';
    if ($isTop && $_SERVER['REQUEST_METHOD'] === 'POST') {
      $keyword = $_POST['site_keyword'] ?? null;
      if (!Csrf::matches('site_access')) {
        $errors[] = '画面の有効期限が切れました。もう一度入力してください。';
      } elseif (!is_string($keyword) || !hash_equals(SITE_KEYWORD, $keyword)) {
        $errors[] = '入場キーワードが違います。';
      } else {
        Session::renew();
        $_SESSION[Session::SITE_ACCESS] = $version;
        header('Location: ' . siteUrl(''), true, 303);
        exit;
      }
    }
    if (!$isTop || $errors) {
      http_response_code(403);
    }
    Template::page(SITE_TITLE . ' | サイト入場', 'templates/pages/site_access', compact('errors'));
    exit;
  }
}
