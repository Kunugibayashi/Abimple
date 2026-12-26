<?php
declare(strict_types=1);

final class RoomContext
{
  use ExtensionSession;

  private function __construct(
    public readonly int $id,
    public readonly string $directory,
    public readonly string $key,
    public readonly RoomStorage $storage,
    public readonly DatabaseInterface $database,
    private $guard
  ) {
  }

  public static function ownsDirectory(array $room): bool
  {
    if (!RoomDirectory::isValid($room['room_directory'])) {
      return false;
    }
    $path = RoomFactory::ROOT . $room['room_directory'];
    $marker = $path . '/db/room.lock';
    return !is_link($path) && !is_link($path . '/db') && !is_link($marker) && is_file($marker)
      && hash_equals($room['room_key'], (string) file_get_contents($marker));
  }

  public static function matches(array $room): bool
  {
    return $room['state'] === 'active' && self::ownsDirectory($room);
  }

  public static function open(DatabaseInterface $database, string $roomId): self
  {
    $id = filter_var($roomId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id && (string) $id === $roomId) {
      $rooms = new RoomsRepository($database);
      if ($rooms->find($id)) {
        // 改名・削除と競合した場合はロック取得後の登録内容で判定する。
        $guard = RoomLock::acquire($id, false);
        clearstatcache();
        $room = $rooms->find($id);
        if ($room && self::matches($room)) {
          return new self($id, $room['room_directory'], $room['room_key'],
            new RoomStorage($database, $id), $database, $guard);
        }
      }
    }
    http_response_code(404);
    Template::render('templates/pages/error', ['message' => 'ルーム一覧から開き直してください。']);
    exit;
  }

  public function remember(array $entry): void
  {
    $characterId = (int) $entry['character_id'];
    $previous = $_SESSION[Session::ROOM_ENTRIES][$characterId] ?? null;
    // 同じ入室への復帰では保持し、別の入室に切り替わるときだけ前回の値を破棄します。
    if ($previous && ($previous['room_key'] !== $this->key || $previous['visit_key'] !== $entry['visit_key'])) {
      RoomEntry::clearVisitData($previous['room_key'], $characterId, $previous);
    }
    $_SESSION[Session::ROOM_ENTRIES][$characterId] = [
      'room_id' => $this->id, 'room_key' => $this->key,
      'entry_key' => $entry['entry_key'], 'visit_key' => $entry['visit_key'], 'id' => (int) $entry['id'],
    ];
  }

  public function visitQuery(array $entry, ?string $extensionId = null): string
  {
    return '&character_id=' . (int) $entry['character_id'] . '&visit_id=' . (int) $entry['id']
      . ($extensionId === null ? '' : '&extension_id=' . rawurlencode($extensionId));
  }

  public function visitUrl(string $page, array $entry): string
  {
    return $this->url($page) . $this->visitQuery($entry);
  }

  public static function endpoint(int $id, string $page, string $area = 'src'): string
  {
    return siteUrl('chat_rooms/' . $area . '/' . $page . '.php?room_id=' . $id);
  }

  public function url(string $page, string $area = 'src'): string
  {
    return self::endpoint($this->id, $page, $area);
  }

  public function asset(string $path): string
  {
    return siteUrl('chat_rooms/rooms/' . $this->directory . '/' . $path);
  }

  public function part(string $name): string
  {
    return APP_ROOT . '/' . Room::template($this->directory, 'parts/' . $name) . '.tpl.php';
  }

  private array $implementations = [];

  public function implementation(string $name): object
  {
    return $this->implementations[$name] ??= Room::implementation($this->directory, $name);
  }
}
