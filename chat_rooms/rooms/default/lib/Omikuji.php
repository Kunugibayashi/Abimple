<?php
declare(strict_types=1);

final class Omikuji
{
  public static function draw(string $text): array
  {
    $items = explode(',', $text);
    $items = array_values(array_filter(array_map(
      static fn(string $item) => preg_replace('/^[\s　]+|[\s　]+$/u', '', $item), $items
    ), static fn(string $item) => $item !== ''));
    if (!$items) {
      throw new InvalidArgumentException('おみくじが設定されていません。');
    }
    $index = random_int(0, count($items) - 1);
    return [$index + 1, $items[$index]];
  }
}
