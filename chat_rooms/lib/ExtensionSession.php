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
  private array $sessionValues;
  private bool $update = false;
  private bool $failed = false;

  // ============================================================
  // 本体による初期化
  // ============================================================

  // 本体が入室を確認した後、この操作で使う接続と拡張機能の情報を複製先に設定する。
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
    // 更新に失敗したときは、操作中の変更をセッションに残さない。
    $context->sessionValues = $_SESSION[Session::EXTENSIONS][$this->key][$id][$entry['character_id']] ?? [];
    $context->update = $update;
    return $context;
  }

  // ============================================================
  // 入室中のルームとキャラクター
  // ============================================================

  /** 現在の入室記録のIDを返します。再入室するとIDは変わります。 */
  public function visitId(): int
  {
    return (int) $this->entry['id'];
  }

  /** 入室中のルームのID、ディレクトリ名、タイトル、公開区分を返します。 */
  public function getRoom(): array
  {
    return ['id' => $this->id, 'directory' => $this->directory, 'title' => $this->settings['title'],
      'secret_type' => $this->settings['secret_type']];
  }

  /** 入室中の本人のキャラクターID、名前、文字色、背景色を返します。 */
  public function getCharacter(): array
  {
    return array_intersect_key($this->character, array_flip(['id', 'full_name', 'color', 'background_color']));
  }

  /**
   * 入室確認済みの本人の名簿から、指定された自由設定の保存値を返します。
   * 未設定は空文字、閲覧権限がない項目は null、未定義の項目はキーを返しません。
   * '0' も保存値なので、未設定の判定には === '' を使います。
   *
   * @param list<string> $keys
   * @return array<string, string|null>
   */
  public function getCharacterFields(array $keys): array
  {
    // RoomAccess が入室記録に設定したログイン名で、名簿画面と同じ公開範囲を適用する。
    $visible = Character::fields($this->entry);
    $freeFields = [...Character::SHORT_FREE_FIELDS, ...Character::LONG_FREE_FIELDS];
    $values = [];
    foreach ($keys as $key) {
      if (!in_array($key, $freeFields, true) || !isset(CHARACTER_FIELDS[$key])) {
        continue;
      }
      $values[$key] = isset($visible[$key]) ? $this->character[$key] : null;
    }
    return $values;
  }

  // ============================================================
  // 拡張機能専用のセッション
  // ============================================================

  /** この拡張機能と入室中のキャラクターに対応する値を取得します。 */
  public function getSession(string $name): mixed
  {
    return $this->sessionValues[$name] ?? null;
  }

  // セッションの変更は、本体が更新権限とトークンを確認した操作に限る。
  private function requireSessionUpdate(): void
  {
    if (!$this->update) {
      throw new DomainException('拡張機能のセッションは更新処理で変更してください。');
    }
  }

  /** 更新処理で、画面を移動しても保持する値を保存します。 */
  public function setSession(string $name, mixed $value): void
  {
    $this->requireSessionUpdate();
    $this->sessionValues[$name] = $value;
  }

  /** 更新処理で、指定した項目だけを削除します。 */
  public function removeSession(string $name): void
  {
    $this->requireSessionUpdate();
    unset($this->sessionValues[$name]);
  }

  /** 更新処理で、この拡張機能の本人分の値だけをすべて削除します。 */
  public function clearSession(): void
  {
    $this->requireSessionUpdate();
    $this->sessionValues = [];
  }

  // ============================================================
  // 入室者・ログ・データベースの参照
  // ============================================================

  /** 現在の入室者のキャラクターID、名前、文字色、背景色を入室順に返します。 */
  public function getMembers(): array
  {
    return $this->connection->query("SELECT character_id, full_name, color, background_color
      FROM {$this->tables['chat_entries']} ORDER BY id")->fetchAll();
  }

  /** 本人が閲覧できるチャットログを取得します。件数の初期値は100件です。 */
  public function getChatLogs(int $limit = 100): array
  {
    return (new ChatLogRepository($this->connection, $this->tables, $this->database))->visible($this->entry, $limit);
  }

  /** 本体と同じルーム用の接続を返します。トランザクションは本体が管理します。 */
  public function getDatabase(): PDO
  {
    return $this->connection;
  }

  /** 定義済みのテーブル名を返します。識別名を省略すると自分の拡張機能を対象にします。 */
  public function table(string $name, ?string $id = null): string
  {
    return $this->names[$id ?? $this->extensionId][$name] ?? throw new LogicException('未定義のテーブルです。');
  }

  // ============================================================
  // 入室維持と発言
  // ============================================================

  /** 自分の最終通信日時とルームの閲覧状態を更新します。 */
  public function heartbeat(): void
  {
    $this->connection->prepare("UPDATE {$this->tables['chat_entries']} SET last_seen_at = CURRENT_TIMESTAMP WHERE id = ?")
      ->execute([$this->visitId()]);
    OnlineRepository::observe($this->connection, $this->tables, $this);
  }

  /** 通常発言を追加します。宛先のキャラクターIDを指定するとささやきになります。 */
  public function speak(string $message, int $recipientId = 0): void
  {
    $this->addExtensionLog(['message' => $message], $recipientId);
  }

  // ============================================================
  // 更新結果の確認とログの保存
  // ============================================================

  // 更新が成功した場合だけ、セッションに反映する値を本体に返す。
  public function checkResult(): array
  {
    if ($this->failed) {
      throw new RuntimeException('発言を保存できません。');
    }
    return $this->sessionValues;
  }

  // 保存が完了するまでは失敗扱いにし、拡張側で例外を捕捉しても部分的に確定させない。
  private function beginLog(): void
  {
    $this->checkResult();
    $this->failed = true;
    if (!$this->update) {
      throw new DomainException('表示中の発言はできません。');
    }
  }

  /** 更新処理で、全員に向けた編集不可のシステム発言を追加します。HTMLも文字として扱います。 */
  public function addSystemLog(string $message): void
  {
    $this->beginLog();
    if (!mb_check_encoding($message, 'UTF-8') || str_contains($message, "\0")) {
      throw new InvalidArgumentException('発言に使用できない文字が含まれています。');
    }
    if (preg_match('/^\s*$/uD', $message)) {
      throw new InvalidArgumentException('発言が存在しません。');
    }
    ChatMessage::validateLength($message);
    // タグも文字として表示する。保存済みのHTMLとして再検証できる形式にそろえる。
    $before = h($message);
    ChatMessage::format($before, true);
    ChatLogRepository::insertSystem($this->connection, $this->tables, $this->entry, $before);
    $this->failed = false;
  }

  /**
   * 更新処理で、編集できる本文と編集できない前後のHTMLを1件の発言として保存します。
   * 複数の機能で組み立てる場合は、parts の識別名ごとに前後のHTMLを指定します。
   *
   * @param array{message?: string, message_before?: string, message_after?: string, parts?: array<string, array{message_before?: string, message_after?: string}>} $data
   */
  public function addExtensionLog(array $data, int $recipientId = 0): void
  {
    $this->beginLog();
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
    $chat = new ChatLogRepository($this->connection, $this->tables, $this->database,
      (int) $this->settings['reply_warning_minutes'] > 0);
    $chat->insert($this->entry, $text, $recipientId, $html['message_before'], $html['message_after']);
    $this->failed = false;
  }
}
