<?php
declare(strict_types=1);

final class EntryRepository
{
  private readonly RoomLifecycle $lifecycle;

  public function __construct(private readonly RoomContext $context)
  {
    $this->lifecycle = RoomLifecycle::forRoom($context);
  }

  public function notice(): string
  {
    return $this->lifecycle->notice;
  }

  private static function announce(PDO $connection, array $tables, array $settings, array $entry, string $action): void
  {
    $suffix = 'が' . $action . 'しました。';
    $message = '<span class="fullname">' . h($entry['full_name']) . '</span>' . $suffix;
    $connection->prepare("INSERT INTO {$tables['chat_logs']}
      (entry_key, character_id, full_name, message_before, message, message_after) VALUES (?, ?, ?, ?, '', '')")
      ->execute([$entry['entry_key'], $entry['character_id'], CHAT_LOG_SYSTEM_NAME, $message]);
    if ($settings['secret_type'] === 0) {
      $history = $tables['entry_exit_history'];
      $connection->prepare("INSERT INTO $history (room_id,room_title,message) VALUES (?,?,?)")
        ->execute([$settings['room_id'], $settings['title'], $entry['full_name'] . $suffix]);
      $limit = $connection->query("SELECT id FROM $history ORDER BY id DESC LIMIT 1 OFFSET 999")->fetchColumn();
      if ($limit !== false) {
        $connection->prepare("DELETE FROM $history WHERE id < ?")->execute([$limit]);
      }
    }
  }

  public function enter(array $user, int $characterId, array $values): array
  {
    return Admission::locked($this->context, $user, $characterId, function (array $character, bool $single) use ($user, $values) {
      $related = ['chat_entries', 'chat_secrets', 'chat_logs', 'entry_exit_history'];
      return $this->lifecycle->run($related, function (PDO $connection, array $tables, array $settings) use (
        $user, $values, $character, $single
      ) {
        $secret = (new RoomRepository($this->context))->secret($connection, $tables);
        if (!RoomAccess::canView($this->context, $settings, $secret)) {
          throw new DomainException('ルームトップから入室キーワードを確認してください。');
        }
        $entries = $tables['chat_entries'];
        $active = $connection->query("SELECT * FROM $entries ORDER BY id")->fetchAll();
        $existing = null;
        foreach ($active as $entry) {
          if ((int) $entry['character_id'] === (int) $character['id'] && (int) $entry['user_id'] === $user['id']) {
            $existing = $entry;
          } elseif ($single && (int) $entry['user_id'] === $user['id']) {
            throw new DomainException('既に他キャラクターで入室しています。');
          }
        }
        if (!RoomAccess::canEnter($this->context, $character, $settings)) {
          throw new DomainException('このルームの入室条件を満たしていません。');
        }
        if ($existing) {
          $visit = $_SESSION[Session::ROOM_ENTRIES][$character['id']] ?? null;
          if (($visit['visit_key'] ?? null) !== $existing['visit_key']) {
            // ログインし直した場合だけ、新しい入室フォームの値を採用する。
            $connection->prepare("UPDATE $entries SET color = ?, background_color = ?, memo = ?,
              last_seen_at = CURRENT_TIMESTAMP WHERE id = ?")
              ->execute([$values['color'], $values['background_color'], $values['memo'], $existing['id']]);
            return self::find($connection, $tables, (int) $existing['id']);
          }
          return $existing;
        }
        $entryKey = $active[0]['entry_key'] ?? bin2hex(random_bytes(16));
        $ends = $tables['chat_ends'];
        if (!$active) {
          $connection->prepare("INSERT INTO $ends (entry_key, room_id, title, participants, secret_type, state)
            VALUES (?, ?, ?, '[]', ?, 'active')")->execute([$entryKey, $this->context->id, $settings['title'], $settings['secret_type']]);
        }
        $visit = bin2hex(random_bytes(16));
        $connection->prepare("INSERT INTO $entries
          (entry_key, visit_key, user_id, character_id, full_name, color, background_color, memo) VALUES (?,?,?,?,?,?,?,?)")
          ->execute([$entryKey, $visit, $user['id'], $character['id'], $character['full_name'],
            $values['color'], $values['background_color'], $values['memo']]);
        $entry = self::find($connection, $tables, (int) $connection->lastInsertId());
        if ($values['announce']) {
          self::announce($connection, $tables, $settings, $entry, '入室');
        }
        return $entry;
      });
    });
  }

  private static function find(PDO $connection, array $tables, int $id): ?array
  {
    $query = $connection->prepare("SELECT * FROM {$tables['chat_entries']} WHERE id = ?");
    $query->execute([$id]);
    return $query->fetch() ?: null;
  }

  public function operate(array $user, int $characterId, int $visitId, string $action, array $values = []): array
  {
    $related = ['chat_entries', 'chat_secrets', 'chat_logs'];
    if (CHAT_ROOM_SHOW_ONLINE === 1 && (GameRepository::handles($action) || in_array($action, ['heartbeat', 'display', 'speak', 'presence'], true))) {
      $related[] = 'chat_onlines';
    }
    if ($action === 'exit') {
      $related[] = 'entry_exit_history';
    }
    return $this->lifecycle->run($related, function (PDO $connection, array $tables, array $settings) use (
      $user, $characterId, $visitId, $action, $values
    ) {
      $entry = self::find($connection, $tables, $visitId);
      $character = RoomAccess::visit($this->context, $user, $entry, $characterId, $visitId);
      if (isset($values['extension_id'])
          && !RoomAccess::canUseExtension($this->context, $values['extension_id'], $character, $settings)) {
        throw new DomainException('拡張機能が利用できません。');
      }
      if ($action === 'exit') {
        if ($values['announce']) {
          self::announce($connection, $tables, $settings, ['full_name' => $character['full_name']] + $entry, '退室');
        }
        return RoomLifecycle::remove($connection, $tables, $settings, $entry) + ['exit_type' => $settings['secret_type']];
      }
      $entry['full_name'] = $character['full_name'];
      $warningMinutes = (int) $settings['reply_warning_minutes'];
      $chat = new ChatLogRepository($connection, $tables, $this->context->database, $warningMinutes > 0);
      $secret = (new RoomRepository($this->context))->secret($connection, $tables);
      $canView = RoomAccess::canView($this->context, $settings, $secret);
      if ($action === 'download') {
        if (!$canView) {
          throw new DomainException('閲覧には入室キーワードの確認が必要です。');
        }
        return ['settings' => $settings, 'character_name' => $entry['full_name'], 'logs' => $chat->visible($entry, 200),
          'participants' => ChatParticipants::current($connection, $tables['chat_entries'])];
      }
      if ($action === 'edit_list') {
        if (!$canView) {
          throw new DomainException('閲覧には入室キーワードの確認が必要です。');
        }
        $logs = $chat->editList($entry, Administrator::isAdmin($user));
        return compact('entry', 'settings', 'logs');
      }
      if ($action === 'edit') {
        // 公開区分変更後も入室は有効。保存時に本文や一覧を返さない。
        $chat->edit($entry, Administrator::isAdmin($user), $values['id'], $values['message']);
        return [];
      }
      if ($action === 'color' || ($action === 'speak' && isset($values['color']))) {
        $color = $values['color'];
        if (!preg_match('/^#[0-9a-f]{6}$/iD', $color)) {
          throw new InvalidArgumentException('文字色は # と6桁の16進数で指定してください。');
        }
        $background = $values['background_color'] ?? $entry['background_color'];
        if (!preg_match('/^#[0-9a-f]{6}$/iD', $background)) {
          throw new InvalidArgumentException('背景色は # と6桁の16進数で指定してください。');
        }
        $connection->prepare("UPDATE {$tables['chat_entries']} SET color = ?, background_color = ? WHERE id = ?")
          ->execute([$color, $background, $visitId]);
        if ($action === 'color') {
          return compact('color', 'background');
        }
        $entry['color'] = $color;
        $entry['background_color'] = $background;
      }
      if ($action === 'recipients') {
        return ['recipients' => $canView ? $chat->recipients($characterId) : []];
      }
      if (($action === 'speak' || GameRepository::handles($action))
          && !RoomAccess::canSpeak($this->context, $character, $settings)) {
        throw new DomainException('このルームでは発言できません。');
      }
      if ($action === 'speak') {
        $entry['memo'] = $values['memo'] ?? $entry['memo'];
        if (mb_strlen($entry['memo']) > 200) {
          throw new InvalidArgumentException('備考は200文字以内で入力してください。');
        }
        $entry['user_name'] = $user['user_name'];
        $chat->speak($entry, $values['message'], $values['recipient_id']);
        if ($values['recipient_id'] === 0) {
          $entry['reply_wait_started_at'] = null;
        }
      }
      if (GameRepository::handles($action)) {
        (new GameRepository($connection, $tables, $this->context))->play($action, $values, $settings, $entry, $character);
      }
      if (GameRepository::handles($action) || in_array($action, ['heartbeat', 'speak', 'presence'], true)) {
        $connection->prepare("UPDATE {$tables['chat_entries']} SET last_seen_at = CURRENT_TIMESTAMP WHERE id = ?")
          ->execute([$visitId]);
      }
      // 端末の時計とのずれを避けるため、本人にだけ経過秒数を返す。
      $replyWarning = null;
      if ($canView && $warningMinutes > 0 && $entry['reply_wait_started_at'] !== null) {
        $started = strtotime($entry['reply_wait_started_at'] . ' UTC');
        $replyWarning = ['minutes' => $warningMinutes, 'elapsed' => max(0, time() - $started)];
      }
      if ($action === 'presence' && $canView) {
        return ['canView' => true, 'replyWarning' => $replyWarning,
          'online' => OnlineRepository::observe($connection, $tables, $this->context)];
      }
      $logs = $canView ? $chat->visible($entry, $values['limit'] ?? 25) : [];
      $recipients = $canView ? $chat->recipients($characterId) : [];
      $online = $canView ? OnlineRepository::observe($connection, $tables, $this->context) : null;
      $participants = $canView ? ChatParticipants::current($connection, $tables['chat_entries']) : [];
      return compact('entry', 'settings', 'canView', 'participants', 'logs', 'recipients', 'online', 'replyWarning');
    });
  }

  public function management(): array
  {
    return $this->lifecycle->run(['chat_entries'], static function (PDO $connection, array $tables) {
      $members = $connection->query("SELECT id, full_name, last_seen_at FROM {$tables['chat_entries']} ORDER BY id")->fetchAll();
      $failures = $connection->query("SELECT entry_key, secret_type, ended_at FROM {$tables['chat_ends']} WHERE state = 'failed'")->fetchAll();
      return compact('members', 'failures');
    }, true);
  }

  public function forceExit(int $visitId): void
  {
    $this->lifecycle->run(['chat_entries'], static function (PDO $connection, array $tables, array $settings) use ($visitId) {
      $entry = self::find($connection, $tables, $visitId);
      if (!$entry) {
        throw new DomainException('対象の入室記録は既に終了しています。');
      }
      return RoomLifecycle::remove($connection, $tables, $settings, $entry);
    });
  }
}
