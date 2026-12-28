<?php
declare(strict_types=1);

final class RoomExtensions
{
  // ============================================================
  // 拡張機能の読み込み
  // ============================================================

  // 設置者のPHPだけを実行する。リクエストの値をファイル名に連結しない。
  public static function file(string $root, string $relative, string $suffix): string
  {
    if (!preg_match('~\A[a-zA-Z0-9_.-]+(?:/[a-zA-Z0-9_.-]+)*\z~', $relative)
        || !str_ends_with($relative, $suffix)) {
      throw new RuntimeException();
    }
    $path = $root;
    foreach (explode('/', $relative) as $part) {
      $path .= '/' . $part;
      if ($part[0] === '.' || is_link($path)) {
        throw new RuntimeException();
      }
    }
    if (!is_file($path) || !is_readable($path)) {
      throw new RuntimeException();
    }
    return $path;
  }

  // PHPの戻り値を配列で受け取り、途中で出力があれば読み込みを中止する。
  public static function load(string $file, ?RoomContext $context = null): array
  {
    ob_start();
    try {
      $result = require $file;
      if (ob_get_length() || !is_array($result)) {
        throw new RuntimeException();
      }
      return $result;
    } finally {
      ob_end_clean();
    }
  }

  // ============================================================
  // ルームトップの説明リンク
  // ============================================================

  // 本体が決める対象室・拡張機能・本人確認用の値は説明リンクから指定させない。
  private static function isValidGuideParams(mixed $params): bool
  {
    if (!is_array($params)) {
      return false;
    }
    $reserved = ['room_id', 'extension_id', 'character_id', 'visit_id', 'user_id', 'token', 'csrf_token'];
    foreach ($params as $key => $value) {
      if (!is_string($key) || !preg_match('/\A[a-z][a-z0-9_]*\z/', $key) || in_array($key, $reserved, true)) {
        return false;
      }
      if (is_int($value)) {
        continue;
      }
      if (!is_string($value) || !preg_match('/\A[^\p{Cc}]*\z/u', $value)) {
        return false;
      }
    }
    return true;
  }

  // 空白だけの見出しや制御文字を含む見出しは表示しない。
  private static function normalizeHeaderLabel(mixed $label): ?string
  {
    if (!is_string($label) || !preg_match('/\S/u', $label) || preg_match('/[\x00-\x1f\x7f]/', $label)) {
      return null;
    }
    return trim($label);
  }

  // 文字列は従来の単独リンク。配列は定義順を保ち、不正な項目だけを省く。
  private static function normalizeTopHeader(mixed $definition): string|array|null
  {
    if (!is_array($definition)) {
      return self::normalizeHeaderLabel($definition);
    }
    if (!array_is_list($definition)) {
      return null;
    }
    $links = [];
    foreach ($definition as $link) {
      if (!is_array($link) || array_diff_key($link, ['label' => true, 'params' => true])) {
        continue;
      }
      $label = self::normalizeHeaderLabel($link['label'] ?? null);
      $params = array_key_exists('params', $link) ? $link['params'] : [];
      if ($label !== null && self::isValidGuideParams($params)) {
        $links[] = ['label' => $label, 'params' => $params];
      }
    }
    return $links ?: null;
  }

  // ============================================================
  // 導入済みの拡張機能とスタイルシート
  // ============================================================

  // このルームの定義を識別名順に読み込む。同じ識別名が複数ある場合はすべて除外する。
  public static function discover(string $directory): array
  {
    $parent = APP_ROOT . '/chat_rooms/rooms/' . $directory . '/extensions';
    if (!is_dir($parent) || is_link($parent)) {
      return [];
    }
    $groups = [];
    foreach (scandir($parent) ?: [] as $folder) {
      $root = $parent . '/' . $folder;
      if ($folder[0] === '.' || !is_dir($root) || is_link($root)) {
        continue;
      }
      try {
        $data = self::load(self::file($root, 'extension.php', '.php'));
        $id = TableName::validate($data['id'] ?? '');
        $groups[$id][] = [$folder, $data];
      } catch (Throwable) {
        continue;
      }
    }
    ksort($groups, SORT_STRING);
    $active = [];
    foreach ($groups as $group) {
      if (count($group) !== 1) {
        continue;
      }
      [$folder, $data] = $group[0];
      try {
        $id = $data['id'];
        $name = $data['name'] ?? null;
        if (!is_string($name) || trim($name) === '' || preg_match('/[\x00-\x1f\x7f]/', $name)) {
          continue;
        }
        $root = $parent . '/' . $folder;
        $url = siteUrl('chat_rooms/rooms/' . rawurlencode($directory) . '/extensions/' . rawurlencode($folder) . '/');
        $item = compact('id', 'name', 'root', 'url');
        // 同一の更新に参加するIDは、サーバー上の定義からのみ受け付ける。
        $item['with'] = $data['with'] ?? [];
        if (!is_array($item['with'])) {
          continue;
        }
        foreach ($item['with'] as $participant) {
          TableName::validate($participant);
        }
        foreach (['panel', 'panel_data', 'top_panel', 'guide', 'admin', 'admin_action', 'initialize'] as $key) {
          if (array_key_exists($key, $data)) {
            $item[$key] = self::file($root, $data[$key], '.php');
          }
        }
        // 削除用PHPは実行時に検証する。ファイル不備を「削除指定なし」として扱わない。
        if (array_key_exists('secret_reset', $data)) {
          $item['secret_reset'] = $data['secret_reset'];
        }
        $header = self::normalizeTopHeader($data['top_header'] ?? null);
        if ($header !== null) {
          $item['top_header'] = $header;
        }
        // 公開指定がない説明ページはログイン中の利用者だけに公開する。
        $item['guide_access'] = $data['guide_access'] ?? 'login';
        if (!in_array($item['guide_access'], ['public', 'login'], true)) {
          continue;
        }
        foreach (['css', 'js', 'top_css', 'top_js', 'log_css'] as $key) {
          $item[$key] = [];
          $assets = $data[$key] ?? [];
          if (!is_array($assets)) {
            throw new RuntimeException();
          }
          foreach ($assets as $relative) {
            $item[$key][$url . $relative] = self::file($root, $relative, str_ends_with($key, 'css') ? '.css' : '.js');
          }
        }
        // 旧定義では入室前後に共通指定されたCSSだけをログ用として扱う。
        if (!array_key_exists('log_css', $data)) {
          $item['log_css'] = array_intersect_key($item['css'], $item['top_css']);
        }
        foreach (['page', 'action'] as $key) {
          if (is_file($root . '/src/' . $key . '.php')) {
            $item[$key] = self::file($root, 'src/' . $key . '.php', '.php');
          }
        }
        $active[$id] = $item;
      } catch (Throwable) {
        continue;
      }
    }
    return $active;
  }

  // 画面固有のCSSに、各拡張のログ用CSSを識別名順で加える。URLの重複は除く。
  public static function styles(array $panels, array $installed): array
  {
    $styles = [];
    foreach ($panels as $panel) {
      $styles += $panel['css'];
    }
    $logStyles = [];
    foreach ($installed as $item) {
      $logStyles += $item['log_css'];
    }
    return array_diff_key($styles, $logStyles) + $logStyles;
  }

  // ============================================================
  // 入室後の操作欄と専用画面
  // ============================================================

  // 入室記録と拡張機能ごとに、CSRFトークンの保存名を分ける。
  public static function token(RoomContext $context, string $id, int $visit): string
  {
    return RoomEntry::token($context, 'extension_' . $id, $visit);
  }

  // 入室者用の操作欄または専用画面を描画する。追加データは操作欄だけで取得する。
  public static function render(RoomContext $context, array $item, string $part): string
  {
    $panelData = $part === 'panel' && isset($item['panel_data'])
      ? self::load($item['panel_data'], $context) : [];
    $room = $context->getRoom();
    $character = $context->getCharacter();
    $members = $context->getMembers();
    $extensionUrl = $item['url'];
    $visit = $context->visitId();
    $csrfToken = Csrf::token(self::token($context, $item['id'], $visit));
    $extension = ['id' => $item['id'], 'name' => $item['name']];
    $entry = ['character_id' => $character['id'], 'id' => $visit];
    $query = $context->visitQuery($entry, $item['id']);
    $extension['page_url'] = $context->url('extension') . $query;
    $extension['action_url'] = $context->url('extension', 'api') . $query;
    $extension['chat_url'] = $context->visitUrl('room_chat', $entry);
    if (isset($item['guide'])) {
      $extension['guide_url'] = ExtensionPages::url($context, $item['id'], 'guide');
    }
    ob_start();
    try {
      if ($part === 'panel') {
        self::panel($item['panel'], $room, $character, $members, $extension, $extensionUrl, $csrfToken, $panelData);
      } else {
        require $item[$part];
      }
      return ob_get_contents();
    } finally {
      ob_end_clean();
    }
  }

  // 操作欄のテンプレートに渡す変数を引数に限定する。
  private static function panel(string $template, array $room, array $character, array $members,
    array $extension, string $extensionUrl, string $csrfToken, array $panelData): void
  {
    require $template;
  }

  // 入室を確認して各操作欄を描画する。失敗しても他の機能の表示は続ける。
  public static function panels(RoomContext $room, array $user, int $character, int $visit,
    ?array $installed = null): array
  {
    $panels = [];
    foreach ($installed ?? self::discover($room->directory) as $item) {
      if (!isset($item['panel']) && !$item['css'] && !$item['js']) {
        continue;
      }
      try {
        $item['html'] = RoomAccess::extension($room, $user, $character, $visit, $item['id'],
          static fn(RoomContext $context) => isset($item['panel']) ? self::render($context, $item, 'panel') : '');
        $panels[] = $item;
      } catch (Throwable) {
        self::failure($room, $item);
      }
    }
    return $panels;
  }

  // 管理者向けの記録を残し、利用者に表示する案内を返す。
  public static function failure(RoomContext $room, array $item, string $field = '', string $reason = '利用停止'): string
  {
    $time = date('Y-m-d H:i:s');
    $record = ['time' => $time, 'room_id' => $room->id, 'extension_id' => $item['id'], 'name' => $item['name'],
      'column' => $field, 'reason' => $reason, 'result' => '中止'];
    error_log(json_encode($record, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . PHP_EOL,
      3, APP_ROOT . '/system_log/errors.log');
    return $time . ' ' . $item['name'] . ' ' . $field . ' ' . $reason . ' 発言本文の修正は不要です。管理者にお知らせください。';
  }
}
