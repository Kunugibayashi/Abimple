<?php
declare(strict_types=1);

// 各室の lib/ にコピーして編集できます。同じリクエストで別室の定義と競合しないようにします。
return new class
{
  // 管理画面からの入力だけは、印の省略を未開示として補う。
  public function cards(string $text, bool $fromForm = false): array
  {
    if (trim($text) === '') {
      return [];
    }
    $cards = [];
    foreach (explode(',', $text) as $card) {
      $card = trim($card);
      if ($fromForm && !str_contains($card, '#')) {
        $card = '0#' . $card;
      }
      if (!preg_match('/^[01]#([^#]+)$/usD', $card, $match) || trim($match[1]) === '') {
        throw new InvalidArgumentException('山札の形式が正しくありません。カード名をカンマで区切り、# は先頭の 0# または 1# にだけ使用してください。');
      }
      $cards[] = $card;
    }
    return $cards;
  }

  public function play(string $text, bool $reset): array
  {
    $cards = $this->cards($text);
    if (!$cards) {
      throw new InvalidArgumentException('山札が設定されていません。');
    }
    $remaining = [];
    foreach ($cards as $index => $card) {
      if ($reset) {
        $cards[$index][0] = '0';
      } elseif ($card[0] === '0') {
        $remaining[] = $index;
      }
    }
    if ($reset) {
      return [implode(",\n", $cards), null];
    }
    if (!$remaining) {
      return [$text, null];
    }
    $selected = $remaining[random_int(0, count($remaining) - 1)];
    $cards[$selected][0] = '1';
    return [implode(",\n", $cards), substr($cards[$selected], 2)];
  }
};
