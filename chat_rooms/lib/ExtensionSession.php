<?php
declare(strict_types=1);

trait ExtensionSession
{
  private PDO $connection;
  private array $tables;
  private array $entry;
  private array $character;
  private array $settings;
  private array $items;
  private array $names;
  private string $extensionId;
  private bool $update = false;
  private bool $failed = false;

  public function forExtension(PDO $connection, array $tables, array $entry, array $character, array $settings,
    array $items, array $names, string $id, bool $update): self
  {
    $context = clone $this;
    $context->connection = $connection;
    $context->tables = $tables;
    $entry['full_name'] = $character['full_name'];
    $context->entry = $entry;
    $context->character = $character;
    $context->settings = $settings;
    $context->items = $items;
    $context->names = $names;
    $context->extensionId = $id;
    $context->update = $update;
    return $context;
  }

  public function visitId(): int
  {
    return (int) $this->entry['id'];
  }

  public function getRoom(): array
  {
    return ['id' => $this->id, 'directory' => $this->directory, 'title' => $this->settings['title'],
      'secret_type' => $this->settings['secret_type']];
  }

  public function getCharacter(): array
  {
    return array_intersect_key($this->character, array_flip(['id', 'full_name', 'color', 'background_color']));
  }

  public function getMembers(): array
  {
    return $this->connection->query("SELECT character_id, full_name, color, background_color
      FROM {$this->tables['chat_entries']} ORDER BY id")->fetchAll();
  }

  public function getChatLogs(int $limit = 100): array
  {
    return (new ChatLogRepository($this->connection, $this->tables, $this->database))->visible($this->entry, $limit);
  }

  public function getDatabase(): PDO
  {
    return $this->connection;
  }

  public function table(string $name, ?string $id = null): string
  {
    return $this->names[$id ?? $this->extensionId][$name] ?? throw new LogicException('未定義のテーブルです。');
  }

  public function heartbeat(): void
  {
    $this->connection->prepare("UPDATE {$this->tables['chat_entries']} SET last_seen_at = CURRENT_TIMESTAMP WHERE id = ?")
      ->execute([$this->visitId()]);
    OnlineRepository::observe($this->connection, $this->tables, $this);
  }

  public function speak(string $message, int $recipientId = 0): void
  {
    $this->addExtensionLog(['message' => $message], $recipientId);
  }

  public function checkResult(): void
  {
    if ($this->failed) {
      throw new RuntimeException('発言を保存できません。');
    }
  }

  // 複数の拡張は parts[id] にサーバーで生成した前後のHTMLを渡す。
  public function addExtensionLog(array $data, int $recipientId = 0): void
  {
    $this->checkResult();
    $this->failed = true;
    if (!$this->update) {
      throw new DomainException('表示中の発言はできません。');
    }
    $text = $data['message'] ?? '';
    if ($text !== '') {
      ChatMessage::validate($text);
    }
    $parts = $data['parts'] ?? [$this->extensionId => $data];
    ksort($parts, SORT_STRING);
    $html = ['message_before' => '', 'message_after' => ''];
    foreach ($parts as $id => $part) {
      $item = $this->items[$id] ?? throw new DomainException('拡張機能を確認できません。');
      foreach (array_keys($html) as $field) {
        $source = $part[$field] ?? '';
        try {
          ChatMessage::format($source, true);
        } catch (InvalidArgumentException $error) {
          // 生成した文やHTMLそのものは記録しない。
          $reason = 'HTMLの書式違反';
          if (preg_match('/（([a-z][a-z0-9:_-]{0,45})）/i', $error->getMessage(), $match)) {
            $reason .= '（' . $match[1] . '）';
          } elseif (str_contains($error->getMessage(), '画像')) {
            $reason = '画像データは使用できません。';
          }
          throw new InvalidArgumentException(RoomExtensions::failure($this, $item, $field, $reason));
        }
        $html[$field] .= $source;
      }
    }
    if ($text === '' && implode('', $html) === '') {
      throw new InvalidArgumentException('発言が存在しません。');
    }
    foreach ($html as $value) {
      ChatMessage::format($value, true);
    }
    (new ChatLogRepository($this->connection, $this->tables, $this->database))->insert(
      $this->entry, $text, $recipientId, $html['message_before'], $html['message_after']
    );
    $this->failed = false;
  }
}
