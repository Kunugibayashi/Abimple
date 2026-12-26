<?php
declare(strict_types=1);

final class RoomEntry
{
  public static function options(DatabaseInterface $database, int $userId): array
  {
    $table = $database->table('characters');
    $query = $database->connection('characters')->prepare(
      "SELECT id, full_name, color, background_color FROM $table WHERE user_id = ? ORDER BY id"
    );
    $query->execute([$userId]);
    return $query->fetchAll();
  }

  // 退室確定後に、その入室に対して現在のPHPセッションで発行したトークンだけを削除します。
  public static function clearVisitData(string $roomKey, int $characterId, array $visit): void
  {
    $visitId = (int) $visit['id'];
    if ($visitId <= 0) {
      return;
    }
    // 管理者が他の利用者を強制退室させた場合も、対象のボタン用トークンを破棄します。
    unset($_SESSION[Session::CSRF_TOKENS]['room_settings_' . $roomKey . '_force_exit_' . $visitId]);

    $saved = $_SESSION[Session::ROOM_ENTRIES][$characterId] ?? null;
    if (!$saved || $saved['room_key'] !== $roomKey || $saved['id'] !== $visitId
        || $saved['visit_key'] !== $visit['visit_key']) {
      return;
    }

    // 操作名には発言編集や拡張機能のIDも含まれるため、前後の区切りを含めて照合します。
    $prefix = self::tokenPrefix($roomKey);
    $suffix = '_' . $visitId;
    foreach (array_keys($_SESSION[Session::CSRF_TOKENS] ?? []) as $name) {
      if (is_string($name) && str_starts_with($name, $prefix) && str_ends_with($name, $suffix)) {
        unset($_SESSION[Session::CSRF_TOKENS][$name]);
      }
    }
    Session::clearExtensions($roomKey, $characterId);
  }

  public static function activeNames(RoomContext $context, int $userId): array
  {
    $here = $elsewhere = [];
    $rooms = new RoomsRepository($context->database);
    foreach ($_SESSION[Session::ROOM_ENTRIES] ?? [] as $characterId => $visit) {
      $id = $visit['room_id'];
      try {
        $room = $rooms->find($id);
        if (!$room || $room['room_key'] !== $visit['room_key']) {
          self::clearVisitData($visit['room_key'], (int) $characterId, $visit);
          continue;
        }
        if (!RoomContext::matches($room)) {
          continue;
        }
        $directory = $room['room_directory'];
        [$db, $table] = $context->database->readRoomTable($id, $directory, 'chat_rooms');
        $minutes = (int) $db->query("SELECT auto_exit_minutes FROM $table")->fetchColumn();
        [$db, $table] = $context->database->readRoomTable($id, $directory, 'chat_entries');
        $query = $db->prepare("SELECT full_name, last_seen_at FROM $table WHERE id = ? AND character_id = ?
          AND user_id = ? AND entry_key = ? AND visit_key = ?");
        $query->execute([$visit['id'], $characterId, $userId, $visit['entry_key'], $visit['visit_key']]);
        $entry = $query->fetch();
        $query->closeCursor();
        if (!$entry) {
          self::clearVisitData($visit['room_key'], (int) $characterId, $visit);
          continue;
        }
        // 期限を過ぎても、DBで退室が確定するまではトークンを残します。
        if ($minutes > 0 && $entry['last_seen_at'] <= gmdate('Y-m-d H:i:s', time() - $minutes * 60)) {
          Session::clearExtensions($visit['room_key'], (int) $characterId);
          continue;
        }
        if ($id === $context->id) {
          $here[] = $entry['full_name'];
        } else {
          $elsewhere[] = $entry['full_name'];
        }
      } catch (RuntimeException $error) {
        // 他室の削除などで確認できない入室記録は案内に含めない。
        continue;
      }
    }
    return [$here, $elsewhere];
  }

  public static function visit(): array
  {
    $options = ['options' => ['min_range' => 1]];
    $character = filter_input(INPUT_GET, 'character_id', FILTER_VALIDATE_INT, $options);
    $visit = filter_input(INPUT_GET, 'visit_id', FILTER_VALIDATE_INT, $options);
    if (!$character || !$visit) {
      throw new DomainException('入室記録を確認できません。');
    }
    return [$character, $visit];
  }

  private static function tokenPrefix(string $roomKey): string
  {
    return 'room_' . $roomKey . '_';
  }

  public static function token(RoomContext $context, string $action, int $visitId): string
  {
    return self::tokenPrefix($context->key) . $action . '_' . $visitId;
  }

  public static function values(): array
  {
    $values = ['color' => inputParam('color', 8), 'background_color' => inputParam('background_color', 8),
      'memo' => inputParam('memo', 200), 'announce' => ($_POST['announce'] ?? '') === '1'];
    foreach (['color', 'background_color'] as $key) {
      if (!preg_match('/^#[0-9a-f]{6}$/iD', $values[$key])) {
        throw new DomainException('色は # と6桁の16進数で指定してください。');
      }
    }
    return $values;
  }
}
