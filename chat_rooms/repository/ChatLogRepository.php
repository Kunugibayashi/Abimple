<?php
declare(strict_types=1);

final class ChatLogRepository
{
  public function __construct(
    private readonly PDO $connection,
    private readonly array $tables,
    private readonly DatabaseInterface $database,
    private readonly bool $trackReplies = false
  ) {
  }

  public function visible(?array $entry = null, int $limit = 200): array
  {
    $visibility = 'recipient_id = 0';
    $parameters = [];
    if ($entry) {
      $visibility .= ' OR character_id = ? OR recipient_id = ?';
      $parameters = [$entry['character_id'], $entry['character_id']];
    }
    $query = $this->connection->prepare('SELECT ' . ChatMessage::DISPLAY_COLUMNS . "
      FROM {$this->tables['chat_logs']} WHERE ($visibility) AND kind IN ('system','message')
      ORDER BY id DESC LIMIT " . max(1, min($limit, 200)));
    $query->execute($parameters);
    return $query->fetchAll();
  }

  public function recipients(int $characterId): array
  {
    if (CHAT_WHISPER_MODE !== 1) {
      return [];
    }
    $query = $this->connection->prepare("SELECT character_id, full_name FROM {$this->tables['chat_entries']}
      WHERE character_id <> ? ORDER BY id");
    $query->execute([$characterId]);
    return $query->fetchAll();
  }

  // 入退室・ゲーム・拡張機能で共通のシステム発言。履歴や発言警告は変更しない。
  public static function insertSystem(PDO $connection, array $tables, array $entry, string $before,
    bool $private = false): void
  {
    $connection->prepare("INSERT INTO {$tables['chat_logs']}
      (entry_key, character_id, full_name, recipient_id, recipient_name, message_before, message, message_after)
      VALUES (?, ?, ?, ?, ?, ?, '', '')")->execute([
        $entry['entry_key'], $entry['character_id'], CHAT_LOG_SYSTEM_NAME, $private ? $entry['character_id'] : 0,
        $private ? $entry['full_name'] : '', $before,
      ]);
  }

  public function speak(array $entry, string $message, int $recipientId): void
  {
    if (preg_match('/^\s*$/uD', $message)) {
      throw new InvalidArgumentException('発言する場合は発言欄に文字を入力してください。');
    }
    ChatMessage::validate($message);
    $this->insert($entry, $message, $recipientId, '', '');
  }

  public function insert(array $entry, string $message, int $recipientId, string $before, string $after): void
  {
    $recipientName = '';
    if ($recipientId !== 0) {
      foreach ($this->recipients((int) $entry['character_id']) as $candidate) {
        if ((int) $candidate['character_id'] === $recipientId) {
          // 宛先の在室を確認してから、送信時点の名簿名を保存する。
          $recipient = (new CharacterRepository($this->database))->find($recipientId);
          $recipientName = $recipient['full_name'] ?? '';
          break;
        }
      }
      if ($recipientName === '') {
        throw new InvalidArgumentException('ささやき先を確認できません。宛先を選び直してください。');
      }
    }
    $query = $this->connection->prepare("INSERT INTO {$this->tables['chat_logs']}
      (entry_key, character_id, user_id, user_name, kind, full_name, color, background_color, recipient_id,
       recipient_name, memo, message_before, message, message_after)
      VALUES (?, ?, ?, ?, 'message', ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $query->execute([$entry['entry_key'], $entry['character_id'], $entry['user_id'], $entry['user_name'],
      $entry['full_name'], $entry['color'],
      $entry['background_color'], $recipientId, $recipientName, $entry['memo'], $before, $message, $after]);

    // 通常発言と同じトランザクションで、送信者だけ解除し、他の人は最初の時刻を保つ。
    // ささやきや拡張機能の装飾だけのログは対象外。
    if ($this->trackReplies && $recipientId === 0 && $message !== '') {
      $this->connection->prepare("UPDATE {$this->tables['chat_entries']}
        SET reply_wait_started_at = CASE WHEN id = ? THEN NULL ELSE CURRENT_TIMESTAMP END
        WHERE entry_key = ? AND (id = ? OR reply_wait_started_at IS NULL)")
        ->execute([$entry['id'], $entry['entry_key'], $entry['id']]);
    }
  }

  // 一覧と保存に同じ条件を使う。管理者も送信者以外のささやきは編集できない。
  private function editable(array $entry, bool $admin): array
  {
    $where = "kind = 'message' AND LENGTH(message) > 0 AND ";
    if ($admin) {
      return [$where . '(recipient_id = 0 OR character_id = ?)', [$entry['character_id']]];
    }
    return [$where . 'entry_key = ? AND character_id = ?', [$entry['entry_key'], $entry['character_id']]];
  }

  public function editList(array $entry, bool $admin): array
  {
    [$where, $parameters] = $this->editable($entry, $admin);
    $accountColumns = $admin ? ', user_id, user_name' : '';
    $query = $this->connection->prepare("SELECT id, created_at, full_name, recipient_id, recipient_name, message$accountColumns
      FROM {$this->tables['chat_logs']} WHERE $where ORDER BY id DESC LIMIT 10000");
    $query->execute($parameters);
    return $query->fetchAll();
  }

  public function edit(array $entry, bool $admin, int $id, string $message): void
  {
    [$where, $parameters] = $this->editable($entry, $admin);
    ChatMessage::validate($message);
    $query = $this->connection->prepare("UPDATE {$this->tables['chat_logs']}
      SET message = ?, revision = revision + 1 WHERE id = ? AND $where");
    $query->execute([$message, $id, ...$parameters]);
    if ($query->rowCount() !== 1) {
      throw new DomainException('この発言は編集できません。');
    }
  }
}
