<?php
declare(strict_types=1);

// EntryRepository が入室を確認し、ルームの設定行をロックした同じ接続で実行する。
final class GameRepository
{
  public function __construct(private readonly PDO $connection, private readonly array $tables,
    private readonly RoomContext $context)
  {
  }

  public static function handles(string $action): bool
  {
    return in_array($action, ['dice', 'omikuji', 'deck', 'reset_deck'], true);
  }

  public function play(string $action, array $values, array $settings, array $entry, array $character): void
  {
    if ($action === 'dice') {
      $this->record($entry, $this->context->implementation('Dice')->play($values['dice'], $character));
      return;
    }

    $isDeck = $action === 'deck' || $action === 'reset_deck';
    if (!$isDeck && !in_array($values['number'], [1, 2, 3], true)) {
      throw new InvalidArgumentException('おみくじIDがありません。');
    }
    $key = $isDeck ? 'deck' : 'omikuji_' . $values['number'];
    $label = Room::GAMES[$key];
    if (!(int) $settings[$key . '_enabled']) {
      throw new InvalidArgumentException($label . 'は使用できません。');
    }
    $name = $settings[$key . '_name'];
    $heading = '（' . h($name) . '）＞ ';
    if ($isDeck) {
      $reset = $action === 'reset_deck';
      [$text, $result] = $this->context->implementation('Deck')->play($settings['deck_text'], $reset);
      if ($text !== $settings['deck_text']) {
        $this->connection->prepare("UPDATE {$this->tables['chat_rooms']} SET deck_text = ?, updated_at = CURRENT_TIMESTAMP WHERE room_id = ?")
          ->execute([$text, $settings['room_id']]);
      }
      if ($result === null) {
        $this->record($entry, $heading . ($reset ? '山札をリセットしました。' : '山札が空です。リセットしてください。'));
        return;
      }
    } else {
      [$position, $result] = $this->context->implementation('Omikuji')->draw($settings[$key . '_text']);
    }
    $private = (int) $settings[$key . '_type'] === 1;
    if ($private) {
      $this->record($entry, $heading . ($isDeck ? 'カードを引きました。' : 'おみくじを引きました。'));
    }
    $number = $isDeck ? '' : '[' . $position . '] ＞ ';
    $this->record($entry, $heading . $number . Room::gameText($result), $private);
  }

  private function record(array $entry, string $content, bool $private = false): void
  {
    $prefix = '<span class="game-player" style="color:' . h($entry['color']) . '">'
      . h($entry['full_name']) . '</span>　';
    $before = $prefix . $content;
    ChatMessage::format($before, true);
    $this->connection->prepare("INSERT INTO {$this->tables['chat_logs']}
      (entry_key, character_id, full_name, recipient_id, recipient_name, message_before, message, message_after)
      VALUES (?, ?, ?, ?, ?, ?, '', '')")->execute([
        $entry['entry_key'], $entry['character_id'], CHAT_LOG_SYSTEM_NAME, $private ? $entry['character_id'] : 0,
        $private ? $entry['full_name'] : '', $before,
      ]);
  }
}
