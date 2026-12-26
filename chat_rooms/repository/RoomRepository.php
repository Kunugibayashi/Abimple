<?php
declare(strict_types=1);

final class RoomRepository
{
  public function __construct(private readonly RoomContext $context)
  {
  }

  private function run(array $related, callable $operation, bool $management = false): mixed
  {
    return RoomLifecycle::forRoom($this->context)->run($related, $operation, $management);
  }

  public function settings(bool $management = false): array
  {
    return $this->run([], static fn(PDO $connection, array $tables, array $settings) => $settings, $management);
  }

  public function save(array $values, string $originalDeck): void
  {
    $this->run(['chat_entries'], static function (PDO $connection, array $tables, array $settings) use ($values, $originalDeck) {
      // 管理画面を開いた後に誰かが引いたカードを、他の設定の保存で裏に戻さない。
      if (!hash_equals(hash('sha256', $settings['deck_text']), $originalDeck)) {
        if (!hash_equals(hash('sha256', $values['deck_text']), $originalDeck) && $values['deck_text'] !== $settings['deck_text']) {
          throw new DomainException('山札が更新されました。管理画面を開き直してから変更してください。');
        }
        $values['deck_text'] = $settings['deck_text'];
      }
      $columns = array_keys(Room::fields());
      $assignments = implode(', ', array_map(static fn(string $column) => $column . ' = ?', $columns));
      $parameters = array_map(static fn(string $column) => $values[$column], $columns);
      $statement = $connection->prepare("UPDATE {$tables['chat_rooms']} SET $assignments, updated_at = CURRENT_TIMESTAMP WHERE room_id = ?");
      $statement->execute([...$parameters, $settings['room_id']]);
      // 無効にした後、以前の返信待ちを再開しない。
      if ((int) $values['reply_warning_minutes'] === 0 && (int) $settings['reply_warning_minutes'] > 0) {
        $connection->exec("UPDATE {$tables['chat_entries']} SET reply_wait_started_at = NULL");
      }
    }, true);
  }

  public function freeSettings(?array $changes = null): array
  {
    return $this->run(['chat_entries', 'chat_secrets'], function (PDO $connection, array $tables, array $settings) use ($changes) {
      if (!$settings['allow_free_settings']
          || !RoomAccess::canView($this->context, $settings, $this->secret($connection, $tables))) {
        throw new DomainException('このルームの自由設定は利用できません。');
      }
      if ($changes !== null) {
        if ($connection->query("SELECT 1 FROM {$tables['chat_entries']} LIMIT 1")->fetchColumn()) {
          throw new DomainException('入室者がいるため、変更できません。');
        }
        $connection->prepare("UPDATE {$tables['chat_rooms']} SET title = ?, guide = ?, updated_at = CURRENT_TIMESTAMP WHERE room_id = ?")
          ->execute([$changes['title'], $changes['guide'], $this->context->id]);
        $settings['title'] = $changes['title'];
        $settings['guide'] = $changes['guide'];
      }
      return $settings;
    });
  }

  public function clearLogs(bool $confirmed): array
  {
    return $this->run(['chat_entries', 'chat_logs', 'chat_log_files'], function (
      PDO $connection, array $tables, array $settings
    ) use ($confirmed) {
      if ($connection->query("SELECT 1 FROM {$tables['chat_entries']} LIMIT 1")->fetchColumn()) {
        throw new DomainException('入室者がいるため、ログは削除できません。');
      }
      if ($confirmed) {
        RoomArchive::discardPending($connection, $tables, $this->context->directory);
        $connection->exec("DELETE FROM {$tables['chat_logs']}");
        $connection->exec("DELETE FROM {$tables['chat_ends']}");
      }
      return $settings;
    });
  }

  public function secret(PDO $connection, array $tables): array
  {
    $query = $connection->prepare("SELECT keyword_hash, revision FROM {$tables['chat_secrets']} WHERE room_id = ?");
    $query->execute([$this->context->id]);
    $secret = $query->fetch();
    if (!$secret) {
      throw new RuntimeException('キーワードの状態を確認できません。');
    }
    return $secret;
  }

  public function top(bool $observe = false, bool $includeLogs = true): ?array
  {
    $related = ['chat_entries', 'chat_secrets', 'chat_logs'];
    if ($observe && CHAT_ROOM_SHOW_ONLINE === 1) {
      $related[] = 'chat_onlines';
    }
    return $this->run($related, function (PDO $connection, array $tables, array $settings) use ($observe, $includeLogs) {
      if (!RoomAccess::canView($this->context, $settings, $this->secret($connection, $tables))) {
        return null;
      }
      $participants = ChatParticipants::current($connection, $tables['chat_entries']);
      $logs = $observe && $includeLogs ? (new ChatLogRepository($connection, $tables, $this->context->database))->visible(null, 100) : [];
      $online = $observe ? OnlineRepository::observe($connection, $tables, $this->context) : null;
      return [$settings, $participants, $logs, $online];
    });
  }

  public function participantCount(): int
  {
    return $this->run(['chat_entries'], static fn(PDO $connection, array $tables) =>
      (int) $connection->query("SELECT COUNT(*) FROM {$tables['chat_entries']}")->fetchColumn());
  }

  public function keyword(string $keyword, bool $setting, ?array $user): int
  {
    if ($keyword === '') {
      throw new DomainException('入室キーワードを入力してください。');
    }
    if (mb_strlen($keyword) < 4 || mb_strlen($keyword) > 20) {
      throw new DomainException('入室キーワードは 4 文字以上 20 文字以内で入力してください。');
    }
    $digest = hash('sha256', $keyword);
    $hash = $setting ? password_hash($digest, PASSWORD_DEFAULT) : '';
    return $this->run(['chat_entries', 'chat_secrets'], function (
      PDO $connection, array $tables, array $settings
    ) use ($digest, $hash, $user, $setting) {
      if ($settings['secret_type'] === 0) {
        throw new DomainException('公開ルームです。ルームトップから開き直してください。');
      }
      if ($setting) {
        if (!RoomAccess::canSetKeyword($this->context, $settings['secret_type'], $user)) {
          throw new DomainException('キーワードの設定権限がありません。');
        }
        if ($connection->query("SELECT COUNT(*) FROM {$tables['chat_entries']}")->fetchColumn()) {
          throw new DomainException('入室者がいるため、入室キーワードを変更できません。');
        }
        $statement = $connection->prepare(
          "UPDATE {$tables['chat_secrets']} SET keyword_hash = ?, revision = revision + 1 WHERE room_id = ?"
        );
        $statement->execute([$hash, $this->context->id]);
        if (!$statement->rowCount()) {
          throw new RuntimeException('キーワードを保存できません。');
        }
        return 0;
      }
      $secret = $this->secret($connection, $tables);
      if (!password_verify($digest, $secret['keyword_hash'])) {
        throw new DomainException('入室キーワードが異なります。');
      }
      return (int) $secret['revision'];
    });
  }
}
