<?php
declare(strict_types=1);

final class Admission
{
  public static function locked(RoomContext $context, array $user, int $characterId, callable $enter): array
  {
    if ($characterId < 1) {
      throw new DomainException('ご自身の名簿からキャラクターを選択してください。');
    }
    $single = CHAT_MULTI_ENTRY_MODE === 1 && !Administrator::isAdmin($user);
    $operation = static function () use ($context, $user, $characterId, $single, $enter) {
      return RoomLock::exclusive('character', $characterId, static function () use (
        $context, $user, $characterId, $single, $enter
      ) {
        $character = RoomAccess::character($context, $user, $characterId);
        self::checkOtherRooms($context, $user, $characterId, $single);
        return $enter($character, $single);
      });
    };
    return $single ? RoomLock::exclusive('user', $user['id'], $operation) : $operation();
  }

  private static function checkOtherRooms(RoomContext $context, array $user, int $characterId, bool $single): void
  {
    $rooms = new RoomsRepository($context->database);
    foreach ($rooms->getManagementList() as $row) {
      $id = (int) $row['id'];
      if ($id === $context->id || $row['state'] !== 'active') {
        continue;
      }
      RoomLock::shared($id, static function () use ($context, $rooms, $id, $user, $characterId, $single) {
        $room = $rooms->find($id);
        if (!$room || $room['state'] !== 'active') {
          return;
        }
        if (!RoomContext::matches($room)) {
          throw new DomainException('他のルームの入室記録を確認できません。');
        }
        $directory = $room['room_directory'];
        $condition = $single ? 'character_id = ? OR user_id = ?' : 'character_id = ?';
        $parameters = $single ? [$characterId, $user['id']] : [$characterId];
        // 無関係な部屋の設定行にはロックをかけない。
        [$connection, $table] = $context->database->readRoomTable($id, $directory, 'chat_entries');
        $query = $connection->prepare("SELECT 1 FROM $table WHERE $condition LIMIT 1");
        $query->execute($parameters);
        $found = $query->fetchColumn();
        $query->closeCursor();
        if (!$found) {
          return;
        }
        $lifecycle = new RoomLifecycle(new RoomStorage($context->database, $id), $id, $directory, $room['room_key']);
        $lifecycle->run(['chat_entries'], static function (PDO $connection, array $tables) use ($condition, $parameters) {
          $query = $connection->prepare("SELECT 1 FROM {$tables['chat_entries']} WHERE $condition LIMIT 1");
          $query->execute($parameters);
          if ($query->fetchColumn()) {
            throw new DomainException('他のルームに入室しています。');
          }
        });
      });
    }
  }
}
