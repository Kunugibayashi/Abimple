<?php
declare(strict_types=1);

final class ListNavigation
{
  // 戻り先は一覧の種別とページ番号だけを保存し、URLは本体側で構成する。
  private const LISTS = [
    'characters' => ['list', 'my_list'],
    'letters' => ['public_list'],
    'archive' => ['list'],
  ];

  public static function remember(string $feature, string $name, int $page): void
  {
    if (in_array($name, self::LISTS[$feature], true)) {
      $_SESSION[Session::PREVIOUS_LIST][$feature] = ['name' => $name, 'page' => $page];
    }
  }

  public static function getUrl(string $feature): string
  {
    $allowed = self::LISTS[$feature];
    $saved = $_SESSION[Session::PREVIOUS_LIST][$feature] ?? [];
    $name = in_array($saved['name'] ?? '', $allowed, true) ? $saved['name'] : $allowed[0];
    $page = min(1000000, max(1, (int) ($saved['page'] ?? 1)));
    return $name . '.php?page=' . $page;
  }
}
