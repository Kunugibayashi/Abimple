<?php
declare(strict_types=1);

final class RoomArchive
{
  // ファイル確定後、倉庫のDB登録前に中断した場合も、削除する室の未登録分だけを破棄する。
  public static function discardUnregistered(DatabaseInterface $database, int $roomId): void
  {
    $table = $database->table('chat_log_files');
    $connection = $database->connection('chat_log_files');
    $check = $connection->prepare("SELECT 1 FROM $table WHERE file_name = ?");
    foreach (new FilesystemIterator(APP_ROOT . '/chat_log_html/files') as $file) {
      $name = $file->getFilename();
      if (!preg_match('/^' . $roomId . '_[a-f0-9]{64}\.html$/D', $name)) {
        continue;
      }
      $check->execute([$name]);
      $registered = $check->fetchColumn();
      $check->closeCursor();
      if (!$registered && ($file->isLink() || !$file->isFile() || !unlink($file->getPathname()))) {
        throw new DomainException('未登録のログを削除できません。保存先を確認してください。');
      }
    }
  }

  public static function discardPending(PDO $connection, array $tables, string $directory): void
  {
    $pending = $connection->query("SELECT room_id, entry_key FROM {$tables['chat_ends']}
      WHERE state IN ('pending','failed') AND secret_type = 0")->fetchAll();
    foreach ($pending as $end) {
      $name = (int) $end['room_id'] . '_' . hash('sha256', $end['entry_key']) . '.html';
      $paths = [APP_ROOT . '/chat_rooms/rooms/' . $directory . '/db/' . $name . '.tmp'];
      $registered = $connection->prepare("SELECT 1 FROM {$tables['chat_log_files']} WHERE file_name = ?");
      $registered->execute([$name]);
      if (!$registered->fetchColumn()) {
        $paths[] = APP_ROOT . '/chat_log_html/files/' . $name;
      }
      foreach ($paths as $path) {
        if (is_link($path) || (file_exists($path) && (!is_file($path) || !unlink($path)))) {
          throw new DomainException('未保存ログの一時ファイルを削除できません。');
        }
      }
    }
  }

  public static function save(PDO $connection, array $tables, array $end, string $directory, array $settings): bool
  {
    $key = $end['entry_key'];
    $name = (int) $end['room_id'] . '_' . hash('sha256', $key) . '.html';
    $target = APP_ROOT . '/chat_log_html/files/' . $name;
    $registered = $connection->prepare("SELECT file_name FROM {$tables['chat_log_files']} WHERE room_id = ? AND entry_key = ?");
    $registered->execute([$end['room_id'], $key]);
    $previous = $registered->fetchColumn();
    $registered->closeCursor();
    if ($previous !== false && $previous !== $name) {
      throw new RuntimeException('倉庫の登録情報が一致しません。');
    }
    if ($previous && is_file($target) && !is_link($target)) {
      return true;
    }
    $rows = $connection->prepare('SELECT ' . ChatMessage::DISPLAY_COLUMNS . " FROM {$tables['chat_logs']}
      WHERE entry_key = ? AND recipient_id = 0 AND kind IN ('system', 'message') ORDER BY id DESC");
    $rows->execute([$key]);
    $first = $rows->fetch();
    if (!$first) {
      return false;
    }
    $snapshot = ChatParticipants::snapshot($end['participants']);
    $settings['guide'] = $snapshot['guide'] ?? $settings['guide'];
    // 登録直前の中断で残った未登録ファイルは、今回の確定データから作り直す。
    if ($previous === false && is_file($target) && !unlink($target)) {
      throw new RuntimeException('未登録ファイルを更新できません。');
    }
    if (!is_file($target)) {
      $temporary = APP_ROOT . '/chat_rooms/rooms/' . $directory . '/db/' . $name . '.tmp';
      if (is_link($temporary) || is_link($target)) {
        throw new RuntimeException('保存先を確認できません。');
      }
      $file = fopen($temporary, 'wb');
      if (!$file) {
        throw new RuntimeException('ログを書き込めません。');
      }
      try {
        $logs = (static function () use ($first, $rows) {
          yield $first;
          while ($row = $rows->fetch()) {
            yield $row;
          }
        })();
        foreach (ChatLogExport::html($directory, $settings, $end['title'], $logs, $snapshot['members']) as $part) {
          self::write($file, $part);
        }
        if (!fflush($file)) {
          throw new RuntimeException('ログの書き込みが完了していません。');
        }
        fclose($file);
        if (!rename($temporary, $target)) {
          throw new RuntimeException('ログを保存できません。');
        }
      } finally {
        if (is_resource($file)) {
          fclose($file);
        }
        if (is_file($temporary)) {
          unlink($temporary);
        }
      }
    }
    if ($previous) {
      return true;
    }
    $insert = $connection->prepare("INSERT INTO {$tables['chat_log_files']}
      (room_id,room_title,entry_key,participants,file_name,created_at) VALUES (?,?,?,?,?,?)");
    $participants = array_map(static fn(array $person) => array_intersect_key($person,
      array_flip(['full_name', 'color', 'background_color'])), array_values($snapshot['members']));
    $insert->execute([$end['room_id'], $end['title'], $key,
      json_encode(['members' => $participants, 'last_log_at' => $first['created_at']], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE), $name, $end['ended_at']]);
    return true;
  }

  private static function write($file, string $content): void
  {
    if (fwrite($file, $content) !== strlen($content)) {
      throw new RuntimeException('ログの書き込みに失敗しました。');
    }
  }
}
