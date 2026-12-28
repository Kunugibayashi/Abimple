<?php
declare(strict_types=1);

final class RoomLifecycle
{
  public string $notice = '';

  public function __construct(
    private readonly RoomStorage $storage,
    private readonly int $roomId,
    private readonly string $directory,
    private readonly string $roomKey
  ) {
  }

  public static function forRoom(RoomContext $context): self
  {
    return new self($context->storage, $context->id, $context->directory, $context->key);
  }

  // 期限切れの確定は、直後の操作が拒否されても取り消さない。
  public function run(array $related, callable $operation, bool $management = false): mixed
  {
    return RoomLock::exclusive('operation', $this->roomId, function () use ($related, $operation, $management) {
      [$pending, $expired] = $this->storage->transaction($this->directory, ['chat_entries'], static function (
        PDO $connection, array $tables, array $settings
      ) {
        // この室の排他取得時に残っていた pending は前回の中断分。管理画面から再開する。
        $connection->exec("UPDATE {$tables['chat_ends']} SET state = 'failed' WHERE state = 'pending'");
        $expired = [];
        $minutes = (int) $settings['auto_exit_minutes'];
        if ($minutes > 0) {
          $query = $connection->prepare("SELECT id, entry_key, visit_key, character_id, full_name, color, background_color FROM {$tables['chat_entries']} WHERE last_seen_at <= ?");
          $query->execute([gmdate('Y-m-d H:i:s', time() - $minutes * 60)]);
          $expired = $query->fetchAll();
          foreach ($expired as $entry) {
            self::remove($connection, $tables, $settings, $entry);
          }
        }
        $pending = $connection->query("SELECT * FROM {$tables['chat_ends']} WHERE state = 'pending'")->fetchAll();
        return [$pending, $expired];
      });
      foreach ($expired as $entry) {
        RoomEntry::clearVisitData($this->roomKey, (int) $entry['character_id'], $entry);
      }
      foreach ($pending as $end) {
        $this->finish($end);
      }
      $result = $this->storage->transaction($this->directory, $related, static function (
        PDO $connection, array $tables, array $settings
      ) use ($operation, $management) {
        if (!$management && $connection->query(
          "SELECT 1 FROM {$tables['chat_ends']} WHERE secret_type = 1 AND state IN ('pending','failed')"
        )->fetchColumn()) {
          throw new DomainException('ログ削除が完了するまでこのルームは利用できません。');
        }
        return $operation($connection, $tables, $settings);
      });
      if (is_array($result) && isset($result['exited_entry'])) {
        $entry = $result['exited_entry'];
        RoomEntry::clearVisitData($this->roomKey, (int) $entry['character_id'], $entry);
        unset($result['exited_entry']);
      }
      if (is_array($result) && isset($result['final_exit'])) {
        $this->finish($result['final_exit']);
      }
      return $result;
    });
  }

  // 自動・強制・手動で共通。最後の1件を削除したときだけ会話終了を確定する。
  public static function remove(PDO $connection, array $tables, array $settings, array $entry): array
  {
    $delete = $connection->prepare("DELETE FROM {$tables['chat_entries']} WHERE id = ? AND entry_key = ?");
    $delete->execute([$entry['id'], $entry['entry_key']]);
    if (!$delete->rowCount()) {
      throw new DomainException('対象の入室記録は既に終了しています。');
    }
    // 途中退室者も含め、入室時の名前と退室直前の色を会話ごとに保存する。
    $query = $connection->prepare("SELECT participants FROM {$tables['chat_ends']} WHERE entry_key = ? AND state = 'active'");
    $query->execute([$entry['entry_key']]);
    $snapshot = ChatParticipants::snapshot($query->fetchColumn());
    $query->closeCursor();
    $person = array_intersect_key($entry, array_flip(['character_id', 'full_name', 'color', 'background_color']));
    foreach ($snapshot['members'] as $index => $previous) {
      if ($previous === $person || ($index < 0 && (int) $previous['character_id'] === (int) $person['character_id'])) {
        unset($snapshot['members'][$index]);
      }
    }
    $snapshot['members'][$entry['id']] = $person;
    krsort($snapshot['members'], SORT_NUMERIC);
    $last = !$connection->query("SELECT 1 FROM {$tables['chat_entries']} LIMIT 1")->fetchColumn();
    if ($last && (int) $settings['secret_type'] === 0) {
      $snapshot['guide'] = $settings['guide'];
    }
    $connection->prepare("UPDATE {$tables['chat_ends']} SET participants = ? WHERE entry_key = ?")
      ->execute([json_encode($snapshot, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE), $entry['entry_key']]);
    if (!$last) {
      return ['exited_entry' => $entry];
    }
    $update = $connection->prepare("UPDATE {$tables['chat_ends']} SET state = 'pending', title = ?,
      secret_type = ?, ended_at = CURRENT_TIMESTAMP WHERE entry_key = ? AND state = 'active'");
    $update->execute([$settings['title'], $settings['secret_type'], $entry['entry_key']]);
    if (!$update->rowCount()) {
      throw new RuntimeException('会話の終了を記録できません。');
    }
    $query = $connection->prepare("SELECT * FROM {$tables['chat_ends']} WHERE entry_key = ?");
    $query->execute([$entry['entry_key']]);
    return ['exited_entry' => $entry, 'final_exit' => $query->fetch()];
  }

  public function retry(string $key): void
  {
    RoomLock::exclusive('operation', $this->roomId, function () use ($key) {
      $end = $this->storage->transaction($this->directory, [], static function (PDO $connection, array $tables) use ($key) {
        $query = $connection->prepare("SELECT * FROM {$tables['chat_ends']} WHERE entry_key = ? AND state = 'failed'");
        $query->execute([$key]);
        return $query->fetch();
      });
      if (!$end) {
        throw new DomainException('再処理の対象がありません。');
      }
      $this->finish($end);
    });
  }

  // 再実行時に拡張機能が外されていても、未削除のまま利用停止を解除しない。
  private function prepareSecretReset(array $end, array &$related): array
  {
    $items = array_filter(RoomExtensions::discover($this->directory),
      static fn(array $item) => array_key_exists('secret_reset', $item));
    $snapshot = ChatParticipants::snapshot($end['participants']);
    $required = $snapshot['secret_reset'] ?? [];
    if (array_diff($required, array_keys($items))) {
      throw new RuntimeException('削除に必要な拡張機能を確認できません。');
    }
    // 削除が失敗しても対象を復元できるよう、終了記録に識別名だけを先に残す。
    $hasPending = $this->storage->transaction($this->directory, [], static function (
      PDO $connection, array $tables
    ) use ($snapshot, $required, $items, $end) {
      if ($required !== array_keys($items)) {
        $snapshot['secret_reset'] = array_keys($items);
        $connection->prepare("UPDATE {$tables['chat_ends']} SET participants = ? WHERE entry_key = ?")
          ->execute([json_encode($snapshot, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE), $end['entry_key']]);
      }
      return $connection->query("SELECT 1 FROM {$tables['chat_ends']} WHERE secret_type = 0 AND state = 'failed'")->fetchColumn();
    });
    if ($hasPending) {
      $related[] = 'chat_log_files';
    }
    foreach ($items as $id => $item) {
      $items[$id]['tables'] = $this->storage->prepareExtension($this->directory, $item);
      if ($items[$id]['tables']) {
        $related[] = 'extension:' . $id;
      }
    }
    return $items;
  }

  private function finish(array $end): void
  {
    $type = (int) $end['secret_type'];
    $related = ['chat_logs'];
    $resets = [];
    try {
      if ((int) $end['room_id'] !== $this->roomId || !in_array($type, [0, 1, 2], true)) {
        throw new RuntimeException('退室時のルーム情報を確認できません。');
      }
      if ($type === 0) {
        $related[] = 'chat_log_files';
      } elseif ($type === 1) {
        $related[] = 'chat_secrets';
        $resets = $this->prepareSecretReset($end, $related);
      }
      $this->storage->transaction($this->directory, $related, function (
        PDO $connection, array $tables, array $settings
      ) use ($end, $type, $related, $resets) {
        $logs = $tables['chat_logs'];
        $ends = $tables['chat_ends'];
        if ($type === 1) {
          if (in_array('chat_log_files', $related, true)) {
            RoomArchive::discardPending($connection, $tables, $this->directory);
          }
          $connection->exec("DELETE FROM $logs");
          $connection->exec("DELETE FROM $ends");
          foreach ($resets as $item) {
            ExtensionPages::resetSecret($connection, $this->roomId, $item);
          }
          $reset = $connection->prepare("UPDATE {$tables['chat_secrets']} SET keyword_hash = '', revision = revision + 1 WHERE room_id = ?");
          $reset->execute([$this->roomId]);
          if (!$reset->rowCount()) {
            throw new RuntimeException('キーワードのリセットに失敗しました。');
          }
          return;
        }
        if ($type === 0 && !RoomArchive::save($connection, $tables, $end, $this->directory, $settings)) {
          $this->notice = '公開対象のログがないため、ログ倉庫には保存していません。';
        }
        $connection->prepare("DELETE FROM $ends WHERE entry_key = ?")->execute([$end['entry_key']]);
        $limit = $connection->query("SELECT id FROM $logs ORDER BY id DESC LIMIT 1 OFFSET 9999")->fetchColumn();
        if ($limit !== false) {
          $connection->prepare("DELETE FROM $logs WHERE id < ? AND entry_key NOT IN (SELECT entry_key FROM $ends)")
            ->execute([$limit]);
        }
      });
    } catch (Throwable $error) {
      $this->notice = '退室は完了しましたが、ログの処理が完了していません。管理者にお問い合わせください。';
      error_log(date('c') . ' room=' . $this->roomId . ' ' . get_class($error) . ' ' . $error->getLine() . PHP_EOL,
        3, APP_ROOT . '/system_log/errors.log');
      $this->storage->transaction($this->directory, [], static function (PDO $connection, array $tables) use ($end) {
        $connection->prepare("UPDATE {$tables['chat_ends']} SET state = 'failed' WHERE entry_key = ?")
          ->execute([$end['entry_key']]);
      });
    }
  }
}
