<?php
declare(strict_types=1);

final class Room
{
  // ルーム管理の設定一覧と、各ルームの編集画面で同じ表示名を使う。
  public const THEME_NAMES = [
    'top' => ['default' => 'デフォルト', 'template_1' => 'シンプル四角', 'template_2' => 'シンプル背景あり',
      'template_3' => 'シンプル四角背景あり'],
    'log' => ['default' => 'デフォルト', 'template_1' => '背景色なし情報量重視'],
  ];
  public const VISIBILITY_NAMES = [0 => '公開', 2 => 'キーワード', 1 => 'シークレット'];
  public const GAME_RESULT_NAMES = [2 => '全員', 1 => '本人のみ'];
  public const GAMES = [
    'omikuji_1' => 'おみくじ1', 'omikuji_2' => 'おみくじ2', 'omikuji_3' => 'おみくじ3', 'deck' => '山札',
  ];

  // 管理画面と抽選結果で、発言と同じ許可タグ・属性を使う。
  public static function gameText(string $text): string
  {
    try {
      // 改行はログの描画時に一度だけ変換する。
      return str_replace('<br />', '', ChatMessage::format($text));
    } catch (InvalidArgumentException) {
      return h($text);
    }
  }

  public static function fields(): array
  {
    $fields = ['title' => 100, 'guide' => 2000, 'secret_type' => 1, 'auto_exit_minutes' => 10,
      'reply_warning_minutes' => 10,
      'top_theme' => 80, 'log_theme' => 80, 'room_css' => 10000, 'color' => 7, 'background_color' => 7,
      'background_image' => 1000, 'allow_free_settings' => 1];
    foreach (self::GAMES as $key => $label) {
      foreach (['enabled' => 1, 'type' => 1, 'name' => 10, 'text' => 10000] as $suffix => $length) {
        $fields[$key . '_' . $suffix] = $length;
      }
    }
    return $fields;
  }

  public static function themes(RoomContext $context, string $type): array
  {
    $names = [];
    foreach (glob(RoomFactory::ROOT . $context->directory . '/css/themes/' . $type . '/*.css') ?: [] as $file) {
      $name = basename($file, '.css');
      if (preg_match('/^[a-z0-9_]{1,80}$/D', $name) && !is_link($file)) {
        $names[] = $name;
      }
    }
    return $names;
  }

  // 配置済みのファイルが不正な場合は、標準版で独自の制限を迂回させない。
  private static function selectFile(string $directory, string $relative, string $standard): string
  {
    if (!RoomDirectory::isValid($directory)) {
      throw new RuntimeException('ルームを確認できません。');
    }
    $local = 'chat_rooms/rooms/' . $directory . '/' . $relative;
    $parent = RoomFactory::ROOT . $directory;
    foreach (explode('/', $relative) as $part) {
      $parent .= '/' . $part;
      if (is_link($parent)) {
        throw new RuntimeException('ルームのリンクは使用できません。');
      }
      if (!file_exists($parent)) {
        if (!is_dir(dirname($parent)) || !is_readable(dirname($parent))) {
          throw new RuntimeException('ルームの保存先を確認できません。');
        }
        return 'chat_rooms/' . $standard;
      }
    }
    if (!is_file($parent) || !is_readable($parent)) {
      throw new RuntimeException('ルームのファイルを読み込めません。');
    }
    return $local;
  }

  public static function implementation(string $directory, string $name): object
  {
    if (!in_array($name, ['RoomRules', 'Dice', 'Omikuji', 'Deck'], true)) {
      throw new LogicException('差し替え対象外です。');
    }
    $path = 'lib/' . $name . '.php';
    return require APP_ROOT . '/' . self::selectFile($directory, $path, $path);
  }

  public static function template(string $directory, string $page): string
  {
    if (!preg_match('~\A(?:(?:parts|export)/)?[a-z_]+\z~', $page)) {
      throw new LogicException('テンプレート名を確認してください。');
    }
    $file = $page . '.tpl.php';
    $path = self::selectFile($directory, 'templates/' . $file, 'templates/room/' . $file);
    return substr($path, 0, -strlen('.tpl.php'));
  }

  public static function render(string $page, array $data): void
  {
    // 発言欄の差し替えにかかわらず、各ゲームのフォームにも同じ入室情報を渡す。
    if ($page === 'room_chat' || $page === 'extension') {
      $data['screenId'] = $page === 'extension' ? $data['extensions'][0]['id'] : null;
      $data['query'] = $data['context']->visitQuery($data['entry'], $data['screenId']);
    }
    // 閲覧を許可されたログだけに適用する。閲覧用の画面では操作欄や初期化処理を呼ばない。
    if ($page === 'room_top' || !empty($data['top']) || !empty($data['canView'])) {
      $installed = $data['installed'] ?? RoomExtensions::discover($data['context']->directory);
      $data['extensionStyles'] = RoomExtensions::styles($data['extensions'] ?? [], $installed);
    }
    Template::render(self::template($data['context']->directory, $page), $data);
  }

  public static function validateDescription(array $values): array
  {
    $errors = [];
    $title = $values['title'];
    if ($title === '') {
      $errors[] = 'ルームタイトルを入力してください。';
    } elseif (mb_strlen($title) > 100 || preg_match('/[\x00-\x1f\x7f]/u', $title)
        || strpbrk($title, '!"#$%&\'()-^\\@[];:/|*?<>`~+=,') !== false) {
      $errors[] = 'ルームタイトルは制御文字や禁止記号を使わず、1～100文字で入力してください。';
    }
    if ($values['guide'] === '') {
      $errors[] = 'ルーム説明を入力してください。';
    } elseif (mb_strlen($values['guide']) > 2000) {
      $errors[] = '説明は2000文字以内で入力してください。';
    }
    return $errors;
  }

  public static function validate(RoomContext $context, array $values): array
  {
    $errors = self::validateDescription($values);
    $image = $values['background_image'];
    if ($image !== '' && (mb_strlen($image) > 1000 || preg_match('/[\x00-\x20<>"\'\\\\]/u', $image)
        || str_starts_with($image, '//') || (str_contains($image, ':')
          && !(str_starts_with($image, 'https://') && filter_var($image, FILTER_VALIDATE_URL))))) {
      $errors[] = '背景画像には1000文字以内の画像パスまたはHTTPSのURLを指定してください。';
    }
    if (!in_array($values['allow_free_settings'], ['0', '1'], true)) {
      $errors[] = '自由設定の可否を選択してください。';
    }
    foreach (self::GAMES as $key => $label) {
      if (!in_array($values[$key . '_enabled'], ['0', '1'], true)
          || !in_array($values[$key . '_type'], ['1', '2'], true)) {
        $errors[] = $label . 'の表示と結果の公開範囲を選択してください。';
      }
      if (mb_strlen($values[$key . '_name']) > 10 || mb_strlen($values[$key . '_text']) > 10000) {
        $errors[] = $label . 'の名前は10文字、内容は10000文字以内で入力してください。';
      }
    }
    if (mb_strlen($values['room_css']) > 10000
        || str_contains($values['room_css'], '<')) {
      $errors[] = 'CSSは10000文字以内です。CSSに「<」は使えません。';
    }
    if (!in_array($values['secret_type'], ['0', '1', '2'], true)) {
      $errors[] = '公開区分を選択してください。';
    }
    if (!ctype_digit($values['auto_exit_minutes']) || (int) $values['auto_exit_minutes'] > 2147483647) {
      $errors[] = '自動退室までの時間は0以上の整数で入力してください。';
    }
    if (!ctype_digit($values['reply_warning_minutes']) || strlen($values['reply_warning_minutes']) > 10
        || (int) $values['reply_warning_minutes'] > 2147483647) {
      $errors[] = '発言警告までの時間は0以上の整数で入力してください。';
    }
    foreach (['color', 'background_color'] as $key) {
      if (!preg_match('/^#[0-9a-f]{6}$/iD', $values[$key])) {
        $errors[] = '色は # と6桁の16進数で指定してください。';
      }
    }
    foreach (['top', 'log'] as $type) {
      if (!in_array($values[$type . '_theme'], self::themes($context, $type), true)) {
        $errors[] = 'テーマを選び直してください。';
      }
    }
    return $errors;
  }
}
