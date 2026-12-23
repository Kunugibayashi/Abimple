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

  public static function open(DatabaseInterface $database, string $path): self
  {
    $directory = basename($path);
    $rooms = new RoomsRepository($database);
    $room = $rooms->findDirectory($directory);
    if ($room && realpath(RoomFactory::ROOT . $directory) === realpath($path)) {
      $id = (int) $room['id'];
      $guard = RoomLock::acquire($id, false);
      clearstatcache();
      $current = $rooms->find($id);
      if ($current && $current['room_directory'] === $directory && self::matches($current)
          && (!isset($_GET['room_id']) || $_GET['room_id'] === (string) $id)) {
        return new self($id, $directory, $current['room_key'], new RoomStorage($database, $id), $database, $guard);
      }
    }
    http_response_code(404);
    Template::render('templates/pages/error', ['message' => 'ルーム一覧から開き直してください。']);
    exit;
  }

  public function remember(array $entry): void
  {
    $_SESSION['room_entries'][$entry['character_id']] = [
      'room_id' => $this->id, 'room_key' => $this->key, 'room_directory' => $this->directory,
      'entry_key' => $entry['entry_key'], 'visit_key' => $entry['visit_key'], 'id' => (int) $entry['id'],
    ];
  }

  public function visitUrl(string $page, array $entry): string
  {
    return $this->url($page) . '&character_id=' . (int) $entry['character_id'] . '&visit_id=' . (int) $entry['id'];
  }

  public function url(string $page): string
  {
    return siteUrl('chat_rooms/rooms/' . $this->directory . '/src/' . $page . '.php?room_id=' . $this->id);
  }
}
