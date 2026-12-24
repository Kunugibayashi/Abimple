<?php
declare(strict_types=1);

final class ChatLogExport
{
  /** 保存ログは単体で開けるよう、画像や外部参照を含む宣言を除いて連結する。 */
  private static function styles(string $directory, array $settings): string
  {
    $root = APP_ROOT . '/chat_rooms/rooms/' . $directory;
    $css = file_get_contents(APP_ROOT . '/css/base.css') . "\n:root{--chat-color:" . $settings['color']
      . ';--chat-background-color:' . $settings['background_color'] . "}\n";
    $styles = ['base'];
    foreach (['top', 'log'] as $type) {
      $theme = $settings[$type . '_theme'];
      $prefix = 'themes/' . $type . '/';
      $styles[] = $prefix . (preg_match('/^[a-z0-9_]{1,80}$/D', $theme)
        && is_file($root . '/css/' . $prefix . $theme . '.css') ? $theme : 'default');
    }
    array_push($styles, 'room', 'chat_log', 'responsive', 'custom');
    foreach ($styles as $name) {
      if ($name === 'room') {
        foreach (RoomExtensions::discover($directory) as $item) {
          foreach ($item['css'] as $file) {
            $css .= file_get_contents($file) . "\n";
          }
        }
      }
      $file = $root . '/css/' . $name . '.css';
      if (is_file($file) && !is_link($file)) {
        $css .= file_get_contents($file) . "\n";
      }
    }
    $css .= $settings['room_css'];
    $css = preg_replace('~/\*.*?\*/~s', '', $css);
    // 文字列中のセミコロン（data URI 等）も同じ宣言として扱う。
    $css = preg_replace_callback('~"(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'|url\([^)]*\)~is',
      static fn(array $match) => strtr($match[0], [';' => ' ', '{' => ' ', '}' => ' ']), $css);
    $parts = preg_split('/([{};])/', $css, -1, PREG_SPLIT_DELIM_CAPTURE);
    $removed = [];
    foreach ($parts as $value) {
      if (preg_match('/^\s*(--[\w-]+)\s*:/', $value, $match) && self::image($value)) {
        $removed[] = $match[1];
      }
    }
    foreach ($parts as $i => $value) {
      if (self::image($value) || array_filter($removed, static fn($name) => str_contains($value, $name))) {
        $parts[$i] = '';
      }
    }
    return implode('', $parts);
  }

  private static function image(string $value): bool
  {
    return strpbrk($value, "<\\") !== false
      || preg_match('~@import|url\s*\(|image-set|image\s*\(|image\s*:|--[\w-]*image|(?:https?:|data:|//)|\.(png|gif|jpe?g|webp|svg|avif|bmp)\b~i', $value);
  }

  public static function html(string $directory, array $settings, string $title, iterable $logs, array $participants = []): Generator
  {
    yield '<!doctype html><html lang="ja"><head><meta charset="utf-8">'
      . '<meta http-equiv="Content-Security-Policy" content="default-src \'none\';style-src \'unsafe-inline\';base-uri \'none\'">'
      . '<meta name="viewport" content="width=device-width,initial-scale=1"><title>' . h($title)
      . '</title><style>' . self::styles($directory, $settings) . '</style></head>'
      . '<body class="room"><main class="room-top">';
    $guide = $settings['guide'];
    ob_start();
    try {
      Template::render('chat_rooms/templates/parts/log_header', compact('title', 'guide', 'participants'));
      $header = ob_get_contents();
    } finally {
      ob_end_clean();
    }
    yield $header . '<section class="chat-log"><div id="id-log-records">';
    foreach ($logs as $log) {
      ob_start();
      try {
        Template::render('chat_rooms/rooms/' . $directory . '/templates/parts/message', compact('log'));
        $record = ob_get_contents();
      } finally {
        ob_end_clean();
      }
      yield $record;
    }
    yield '</div></section></main></body></html>';
  }

  public static function download(RoomContext $context, array $settings, iterable $logs, string $prefix,
    array $participants = [], string $characterName = ''): void
  {
    $suffix = match ($prefix) {
      'current' => logFilePart($settings['title']) . '_' . logFilePart($characterName),
      'room' => 'admin_roomlog_' . $context->id,
      'whisper' => 'admin_whisperlog_' . $context->id,
    };
    $name = date('YmdHi') . '_' . logFilePart(SITE_TITLE) . '_' . $suffix;
    sendLogFileName(mb_strcut($name, 0, 240) . '.html', $prefix . '_' . $context->id . '.html');
    foreach (self::html($context->directory, $settings, $settings['title'], $logs, $participants) as $part) {
      echo $part;
    }
  }

  public static function admin(RoomContext $context, bool $whisper): void
  {
    ini_set('memory_limit', PHP_MEMORY_LIMIT);
    RoomLifecycle::forRoom($context)->run(['chat_logs'], static function (
      PDO $connection, array $tables, array $settings
    ) use ($context, $whisper) {
      $condition = $whisper ? 'recipient_id <> 0' : 'recipient_id = 0';
      $rows = $connection->query('SELECT ' . ChatMessage::DISPLAY_COLUMNS . " FROM {$tables['chat_logs']} WHERE $condition ORDER BY id DESC");
      self::download($context, $settings, $rows, $whisper ? 'whisper' : 'room');
    }, true);
  }
}
