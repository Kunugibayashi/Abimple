<?php
declare(strict_types=1);

final class RoomAccess
{
  public static function character(RoomContext $context, array $user, int $characterId): array
  {
    $character = (new CharacterRepository($context->database))->find($characterId);
    if (!$character || (int) $character['user_id'] !== $user['id']) {
      throw new DomainException('ご自身の名簿からキャラクターを選択してください。');
    }
    return $character;
  }

  public static function visit(RoomContext $context, array $user, ?array $entry, int $characterId, int $visitId): array
  {
    $saved = $_SESSION[Session::ROOM_ENTRIES][$characterId] ?? null;
    // 別の利用者の操作で退室が確定した場合は、本人の次の入室確認で破棄します。
    // 古いタブからの通信で、新しい入室の値を消さないようにします。
    if ($saved && $saved['room_key'] === $context->key && $saved['id'] === $visitId
        && (!$entry || $entry['visit_key'] !== $saved['visit_key'])) {
      RoomEntry::clearVisitData($context->key, $characterId, $saved);
    }
    if (!$entry || !$saved || $saved['room_id'] !== $context->id || $saved['room_key'] !== $context->key
        || $saved['id'] !== $visitId
        || $visitId !== (int) $entry['id'] || $user['id'] !== (int) $entry['user_id']
        || $characterId !== (int) $entry['character_id'] || $saved['entry_key'] !== $entry['entry_key']
        || !hash_equals($saved['visit_key'], $entry['visit_key'])) {
      throw new DomainException('入室していません。ルームトップから入り直してください。');
    }
    return self::character($context, $user, $characterId);
  }

  public static function canView(RoomContext $context, array $settings, array $secret): bool
  {
    return (int) $settings['room_id'] === $context->id && in_array($settings['secret_type'], [0, 1, 2], true)
      && ($settings['secret_type'] === 0 || ($secret['keyword_hash'] !== ''
        && ($_SESSION[Session::ROOM_KEYWORDS][$context->key] ?? null) === (int) $secret['revision']))
      && $context->implementation('RoomRules')->canView($settings, $secret, $context);
  }

  public static function canSetKeyword(RoomContext $context, int $type, ?array $user): bool
  {
    return ($type === 1 || ($type === 2 && Administrator::isAdmin($user)))
      && $context->implementation('RoomRules')->canSetKeyword($type, $user);
  }

  public static function canEnter(RoomContext $context, array $character, array $settings): bool
  {
    return $context->implementation('RoomRules')->canEnter($character, $settings);
  }

  public static function canSpeak(RoomContext $context, array $character, array $settings): bool
  {
    return $context->implementation('RoomRules')->canSpeak($character, $settings);
  }

  public static function canUseExtension(RoomContext $context, string $id, array $character, array $settings): bool
  {
    return $context->implementation('RoomRules')->canUseExtension($id, $character, $settings);
  }

  private static function checkExtension(RoomContext $room, PDO $connection, array $tables, array $settings,
    array $user, int $character, int $visit, array $items): array
  {
    $query = $connection->prepare("SELECT * FROM {$tables['chat_entries']} WHERE id = ?");
    $query->execute([$visit]);
    $entry = $query->fetch() ?: null;
    $owner = self::visit($room, $user, $entry, $character, $visit);
    $secret = (new RoomRepository($room))->secret($connection, $tables);
    if (!self::canView($room, $settings, $secret)) {
      throw new DomainException('閲覧には入室キーワードの確認が必要です。');
    }
    foreach ($items as $item) {
      if (!self::canUseExtension($room, $item['id'], $owner, $settings)) {
        throw new DomainException('この拡張機能は利用できません。');
      }
    }
    $entry['user_name'] = $user['user_name'];
    return [$entry, $owner];
  }

  // 本体のinit.phpを読み込んだ外部の入口でも、キャラクター別の入室記録から解決する。
  public static function forVisit(DatabaseInterface $database, Auth $auth, int $characterId, int $visitId,
    string $extensionId, callable $operation, bool $update = false, ?RoomContext $target = null): mixed
  {
    $user = $auth->currentUser();
    $saved = $_SESSION[Session::ROOM_ENTRIES][$characterId] ?? null;
    if (!$user || !$saved || $saved['id'] !== $visitId) {
      throw new DomainException('現在の入室情報を確認できません。');
    }
    $room = $target ?? RoomContext::open($database, (string) $saved['room_id']);
    if ((isset($_GET['room_id']) && $_GET['room_id'] !== (string) $room->id)
        || $room->id !== $saved['room_id'] || $room->key !== $saved['room_key']) {
      throw new DomainException('対象ルームを確認できません。');
    }
    self::character($room, $user, $characterId);
    if ($update && !Csrf::matches(RoomExtensions::token($room, $extensionId, $visitId))) {
      throw new DomainException('画面を開き直してから操作してください。');
    }
    return self::extension($room, $user, $characterId, $visitId, $extensionId, $operation, $update);
  }

  // DDLは更新のトランザクションに混ぜない。初期化前と実行時の両方で照合する。
  public static function extension(RoomContext $room, array $user, int $character, int $visit, string $id,
    callable $operation, bool $update = false, array $also = []): mixed
  {
    $available = RoomExtensions::discover($room->directory);
    $items = [];
    if ($update && isset($available[$id])) {
      $also = array_merge($also, $available[$id]['with']);
    }
    foreach ([$id, ...$also] as $key) {
      $items[$key] = $available[$key] ?? throw new DomainException('拡張機能が利用できません。');
    }
    ksort($items, SORT_STRING);
    $lifecycle = RoomLifecycle::forRoom($room);
    $related = ['chat_entries', 'chat_secrets', 'chat_logs'];
    // 発言権限も独自初期化の前と、実際に更新する時点の両方で確認する。
    $check = static function (PDO $pdo, array $tables, array $settings) use ($room, $user, $character, $visit, $items, $update) {
      [$entry, $owner] = self::checkExtension($room, $pdo, $tables, $settings, $user, $character, $visit, $items);
      if ($update && !self::canSpeak($room, $owner, $settings)) {
        throw new DomainException('このルームでは発言できません。');
      }
      return [$entry, $owner];
    };
    $settings = $lifecycle->run($related, static function (PDO $pdo, array $tables, array $settings) use ($check) {
      $check($pdo, $tables, $settings);
      return $settings;
    });
    $names = [];
    foreach ($items as $item) {
      $key = $item['id'];
      ExtensionPages::initialize($room, $item, $settings);
      $names[$key] = ExtensionStorage::prepare($room, $item);
      if ($names[$key]) {
        $related[] = 'extension:' . $key;
      }
    }
    if (CHAT_ROOM_SHOW_ONLINE === 1) {
      $related[] = 'chat_onlines';
    }
    $result = $lifecycle->run($related, static function (PDO $pdo, array $tables, array $settings) use (
      $room, $items, $names, $check, $operation, $id, $update
    ) {
      [$entry, $owner] = $check($pdo, $tables, $settings);
      $context = $room->forExtension($pdo, $tables, $entry, $owner, $settings, $items, $names, $id, $update);
      $value = $operation($context, $items[$id]);
      return ['value' => $value, 'session' => $context->checkResult()];
    });

    // DBの確定後に、対象の拡張機能とキャラクターの値だけを反映します。
    if ($update) {
      if ($result['session']) {
        $_SESSION[Session::EXTENSIONS][$room->key][$id][$character] = $result['session'];
      } else {
        Session::clearExtensions($room->key, $character, $id);
      }
    }
    return $result['value'];
  }
}
