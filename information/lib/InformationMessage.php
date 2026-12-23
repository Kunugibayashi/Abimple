<?php
declare(strict_types=1);

final class InformationMessage
{
  // 本文は入力のまま保存し、表示時に許可した書式だけを組み立てる。
  public static function format(string $message): string
  {
    $parts = preg_split('/(<[^<>\r\n]*>)/', $message, -1, PREG_SPLIT_DELIM_CAPTURE);
    $html = '';
    $openTags = [];
    foreach ($parts as $part) {
      if (preg_match('~^</(ruby|rt|rp|span|div)>$~iD', $part, $match)
          && end($openTags) === strtolower($match[1])) {
        $html .= '</' . array_pop($openTags) . '>';
      } elseif (preg_match('~^<(ruby|rt|rp)>$~iD', $part, $match)) {
        $tag = strtolower($match[1]);
        $openTags[] = $tag;
        $html .= '<' . $tag . '>';
      } elseif (preg_match('~^<(span|div) class="([^"]*)">$~iD', $part, $match)) {
        $tag = strtolower($match[1]);
        $openTags[] = $tag;
        $html .= '<' . $tag . ' class="' . h($match[2]) . '">';
      } elseif (preg_match('~^<span style="([^"]*)">$~iD', $part, $match) && self::isAllowedStyle($match[1])) {
        $openTags[] = 'span';
        $html .= '<span style="' . h($match[1]) . '">';
      } else {
        $html .= nl2br(h($part));
      }
    }
    // 文字数上限で閉じタグが欠けた場合も、装飾を本文の外に持ち越さない。
    while ($openTags) {
      $html .= '</' . array_pop($openTags) . '>';
    }
    return $html;
  }

  private static function isAllowedStyle(string $style): bool
  {
    foreach (explode(';', $style) as $declaration) {
      if (trim($declaration) === '') {
        continue;
      }
      [$name, $value] = array_pad(explode(':', $declaration, 2), 2, '');
      $pattern = match (strtolower(trim($name))) {
        'color', 'background-color' => '/^(?:[a-z]+|#[0-9a-f]{3,8}|(?:rgba?|hsla?)\([0-9., %]+\))$/iD',
        'font-weight' => '/^(?:normal|bold|bolder|lighter|[1-9]00)$/iD',
        'font-size' => '/^(?:[0-9]*\.?[0-9]+(?:px|pt|em|rem|%)|(?:xx?-)?(?:small|large)|medium|smaller|larger)$/iD',
        'font-style' => '/^(?:normal|italic|oblique)$/iD',
        'text-decoration' => '/^(?:none|underline|overline|line-through)$/iD',
        default => null,
      };
      if (!$pattern || !preg_match($pattern, trim($value))) {
        return false;
      }
    }
    return true;
  }
}
