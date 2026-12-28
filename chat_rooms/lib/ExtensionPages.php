<?php
declare(strict_types=1);

// 入室記録を使わない拡張機能の入口。入室者用の RoomContext は拡張側に渡さない。
final class ExtensionPages
{
  // ============================================================
  // 入室不要のページのURLと公開範囲
  // ============================================================

  // 説明・管理画面と設定更新のURLは、本体の入口を使って組み立てる。
  public static function url(RoomContext $context, string $id, string $page): string
  {
    $area = $page === 'admin_action' ? 'api' : 'src';
    $name = $page === 'guide' ? 'extension_guide' : 'extension_admin';
    return $context->url($name, $area) . '&extension_id=' . rawurlencode($id);
  }

  // ルームを閲覧できる利用者に、説明ページの公開条件を適用する。
  private static function canRead(array $item, ?array $user): bool
  {
    return isset($item['guide']) && ($item['guide_access'] === 'public' || $user !== null);
  }

  // 入室前の表示に必要なルームIDとタイトルだけを渡す。
  private static function getRoomInfo(RoomContext $context, array $settings): array
  {
    return ['id' => $context->id, 'title' => $settings['title']];
  }

  // PHPに渡すのは表示用の情報と対象機能のURLだけ。入室者用のURLやトークンは含めない。
  private static function getLinks(RoomContext $context, array $item, ?array $user): array
  {
    $id = $item['id'];
    $links = ['id' => $id, 'name' => $item['name'], 'top_url' => $context->url('room_top')];
    if (self::canRead($item, $user)) {
      $links['guide_url'] = self::url($context, $id, 'guide');
    }
    if (isset($item['admin']) && Administrator::isAdmin($user)) {
      $links['admin_url'] = self::url($context, $id, 'admin');
      if (isset($item['admin_action'])) {
        $links['admin_action_url'] = self::url($context, $id, 'admin_action');
      }
    }
    return $links;
  }

  // ============================================================
  // 初期化とPHPの実行
  // ============================================================

  // 本体のサイト共通接続を使用する。独自の表の作成は必ず更新開始前に済ませる。
  public static function initialize(RoomContext $context, array $item, array $settings): void
  {
    if (isset($item['initialize'])) {
      self::execute($item['initialize'], self::getRoomInfo($context, $settings),
        ['id' => $item['id'], 'name' => $item['name']], $context->database->connection('rooms'));
    }
  }

  // 最終退室時は入室者の情報を渡さず、対象室とこの機能専用の表だけを案内する。
  public static function resetSecret(PDO $connection, int $roomId, array $item): void
  {
    $file = RoomExtensions::file($item['root'], $item['secret_reset'], '.php');
    $extension = ['id' => $item['id'], 'name' => $item['name'], 'tables' => $item['tables']];
    self::execute($file, ['id' => $roomId], $extension, $connection);
  }

  // 拡張内の変数と本体のバッファ管理用変数は、別々の関数内で扱う。
  private static function capture(callable $operation): string
  {
    $level = ob_get_level();
    ob_start();
    try {
      if ($operation() === false || ob_get_level() !== $level + 1) {
        throw new RuntimeException();
      }
      return ob_get_contents();
    } finally {
      // 部品が自分のバッファを閉じずに失敗しても、途中のHTMLを残さない。
      while (ob_get_level() > $level) {
        if (!ob_end_clean()) {
          break;
        }
      }
    }
  }

  // 初期化・更新の失敗は例外または return false で通知する。処理中の出力は許可しない。
  private static function execute(string $file, array $room, array $extension, PDO $connection): void
  {
    $output = self::capture(static function () use ($file, $room, $extension, $connection) {
      return require $file;
    });
    if ($output !== '') {
      throw new RuntimeException();
    }
  }

  // 説明・管理用PHPは $connection で自分の表を参照し、表示可能な値だけをテンプレートに渡す。
  private static function render(string $file, array $room, array $extension, string $extensionUrl,
    ?PDO $connection = null, ?string $csrfToken = null): string
  {
    return self::capture(static function () use ($file, $room, $extension, $extensionUrl, $connection, $csrfToken) {
      return require $file;
    });
  }

  // ============================================================
  // ルームトップのリンクと表示欄
  // ============================================================

  // 閲覧許可後のルームトップ専用。リンクだけなら拡張の初期化や部品の描画は不要。
  public static function getTopHeaderLinks(RoomContext $context, ?array $user, array $installed): array
  {
    $headers = [];
    foreach ($installed as $item) {
      if (!isset($item['top_header'])) {
        continue;
      }
      $guideUrl = self::getLinks($context, $item, $user)['guide_url'] ?? null;
      if ($guideUrl === null) {
        continue;
      }
      if (is_string($item['top_header'])) {
        $headers[] = ['label' => $item['top_header'], 'url' => $guideUrl];
        continue;
      }
      // 同じ説明ページに検証済みの引数だけを加える。表示内容の選択は拡張機能が行う。
      $links = [];
      foreach ($item['top_header'] as $link) {
        $query = http_build_query($link['params'], '', '&', PHP_QUERY_RFC3986);
        $links[] = ['label' => $link['label'], 'url' => $guideUrl . ($query === '' ? '' : '&' . $query)];
      }
      $headers[] = ['name' => $item['name'], 'links' => $links];
    }
    return $headers;
  }

  // ルームトップの閲覧許可後に呼ぶ。描画できた部品の素材だけを読み込む。
  public static function getTopPanels(RoomContext $context, array $settings, ?array $user, array $installed): array
  {
    $panels = [];
    foreach ($installed as $item) {
      if (!isset($item['top_panel'])) {
        continue;
      }
      try {
        self::initialize($context, $item, $settings);
        $html = self::render($item['top_panel'], self::getRoomInfo($context, $settings),
          self::getLinks($context, $item, $user), $item['url']);
        $panels[] = ['html' => $html, 'css' => $item['top_css'], 'js' => $item['top_js']];
      } catch (Throwable) {
        RoomExtensions::failure($context, $item, '', '入室前の表示失敗');
      }
    }
    return $panels;
  }

  // ============================================================
  // 既存の拡張機能との互換性
  // ============================================================

  // 旧名でヘッダーリンクを取得する。名前付き引数も維持する。
  public static function topHeaderLinks(RoomContext $context, ?array $user, array $installed): array
  {
    return self::getTopHeaderLinks($context, $user, $installed);
  }

  // 旧名でルームトップの表示欄を取得する。名前付き引数も維持する。
  public static function topPanels(RoomContext $context, array $settings, ?array $user, array $installed): array
  {
    return self::getTopPanels($context, $settings, $user, $installed);
  }

  // ============================================================
  // 説明ページと管理画面
  // ============================================================

  // 説明ページはルームトップと同じ閲覧条件。ログや参加者の取得・入室維持は行わない。
  private static function getGuideSettings(RoomContext $context): array
  {
    return RoomLifecycle::forRoom($context)->run(['chat_secrets'],
      static function (PDO $connection, array $tables, array $settings) use ($context) {
        $secret = (new RoomRepository($context))->secret($connection, $tables);
        if (!RoomAccess::canView($context, $settings, $secret)) {
          throw new DomainException('ルームトップで閲覧条件を確認してください。');
        }
        return $settings;
      });
  }

  // $page は各入口で固定する。管理者の確認は表示時と更新時の両方で行う。
  public static function handle(RoomContext $context, Auth $auth, string $page): void
  {
    $update = $page === 'admin_action';
    $method = $update ? 'POST' : 'GET';
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
      header('Allow: ' . $method);
      http_response_code(405);
      return;
    }
    $user = $page === 'guide' ? $auth->currentUser() : $auth->requireAdmin();
    $id = is_string($_GET['extension_id'] ?? null) ? $_GET['extension_id'] : '';
    $item = RoomExtensions::discover($context->directory)[$id] ?? null;
    if (!isset($item[$page]) || ($update && !isset($item['admin']))
        || ($page === 'guide' && !self::canRead($item, $user))) {
      throw new DomainException('このページは利用できません。');
    }
    $tokenName = 'extension_admin_' . $context->key . '_' . $id;
    if ($update) {
      Csrf::verify($tokenName);
    }
    $settings = $page === 'guide' ? self::getGuideSettings($context) : (new RoomRepository($context))->settings();
    $room = self::getRoomInfo($context, $settings);
    $extension = self::getLinks($context, $item, $user);
    if ($page === 'guide') {
      // 公開の説明ページ内で表示を切り替えるため、ログインの有無だけを渡す。
      $extension['is_logged_in'] = $user !== null;
    }
    try {
      self::initialize($context, $item, $settings);
      $connection = $context->database->connection('rooms');
      if ($update) {
        $context->database->transaction($connection, static function (PDO $connection) use ($item, $room, $extension) {
          self::execute($item['admin_action'], $room, $extension, $connection);
        });
        header('Location: ' . $extension['admin_url'], true, 303);
        return;
      }
      $token = $page === 'admin' && isset($item['admin_action']) ? Csrf::token($tokenName) : null;
      $html = self::render($item[$page], $room, $extension, $item['url'], $connection, $token);
    } catch (InvalidArgumentException $error) {
      http_response_code(422);
      Template::render('templates/pages/error', ['message' => $error->getMessage()]);
      return;
    } catch (Throwable) {
      RoomExtensions::failure($context, $item, '', '拡張機能の処理失敗');
      http_response_code(503);
      Template::render('templates/pages/error', ['message' => '拡張機能の処理に失敗しました。']);
      return;
    }
    Room::render('extension_info', compact('context', 'settings', 'extension', 'html', 'page'));
  }
}
