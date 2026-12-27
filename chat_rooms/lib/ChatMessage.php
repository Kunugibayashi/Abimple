<?php
declare(strict_types=1);

final class ChatMessage
{
  // 閲覧・HTML出力には管理者の発言編集でだけ使うアカウント情報を渡さない。
  public const DISPLAY_COLUMNS = 'id, character_id, created_at, kind, full_name, color,
    background_color, memo, recipient_id, recipient_name, message_before, message, message_after, revision';

  public static function validate(string $message): void
  {
    self::validateLength($message);
    self::format($message);
  }

  public static function validateLength(string $message): void
  {
    if ($message === '') {
      throw new InvalidArgumentException('発言が存在しません。');
    }
    if (mb_strlen($message) > 3000) {
      throw new InvalidArgumentException('発言は3000文字以内で入力してください。');
    }
  }

  // 出力時にも各欄を独立して検証し、許可した要素と属性だけで組み直す。
  public static function render(array $row): string
  {
    $html = '';
    foreach (['message_before', 'message', 'message_after'] as $field) {
      try {
        $html .= self::format($row[$field], $field !== 'message');
      } catch (InvalidArgumentException) {
        $html .= nl2br(h($row[$field]));
      }
    }
    return $html;
  }

  public static function format(string $source, bool $generated = false): string
  {
    if (preg_match('/data\s*:\s*image\//i', $source)) {
      throw new InvalidArgumentException('発言に画像データを埋め込むことはできません。');
    }
    if (!str_contains($source, '<')) {
      return nl2br(h($generated ? htmlspecialchars_decode($source, ENT_QUOTES) : $source));
    }
    if (preg_match_all('/<\s*\/?\s*([a-z][\w:-]*)\b/i', $source, $matches)) {
      foreach ($matches[1] as $name) {
        self::tag(strtolower($name));
      }
    }
    $syntax = '発言内のHTMLタグが正しくありません。';
    if (str_contains($source, '<!') || str_contains($source, '<?') || str_contains($source, '/>')) {
      throw new InvalidArgumentException($syntax);
    }
    // 利用者の & は通常の文字として扱い、実体参照には展開しない。
    $document = new DOMDocument();
    $xml = '<root>' . ($generated ? $source : str_replace('&', '&amp;', $source)) . '</root>';
    if (!$document->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
      throw new InvalidArgumentException($syntax);
    }
    return self::children($document->documentElement);
  }

  private static function tag(string $name): void
  {
    if (!in_array($name, ['ruby', 'rt', 'rp', 'span', 'div'], true)) {
      throw new InvalidArgumentException("発言に使用できないタグ（{$name}）が含まれています。発言内容を修正してください。");
    }
  }

  private static function children(DOMElement $parent): string
  {
    $html = '';
    foreach ($parent->childNodes as $node) {
      if ($node instanceof DOMText) {
        $html .= nl2br(h($node->data));
        continue;
      }
      if (!$node instanceof DOMElement || $node->namespaceURI !== null || $node->hasAttribute('xmlns')) {
        throw new InvalidArgumentException('発言内のHTMLタグが正しくありません。');
      }
      $name = strtolower($node->tagName);
      self::tag($name);
      $html .= '<' . $name;
      foreach ($node->attributes as $attribute) {
        $key = $attribute->nodeName;
        if ($key === 'style' && $name === 'span') {
          self::style($attribute->value);
        } elseif ($key !== 'class' || !in_array($name, ['span', 'div'], true)) {
          throw new InvalidArgumentException("発言の{$name}に属性（{$key}）は使用できません。");
        }
        $html .= ' ' . $key . '="' . h($attribute->value) . '"';
      }
      $html .= '>' . self::children($node) . '</' . $name . '>';
    }
    return $html;
  }

  private static function style(string $style): void
  {
    $formats = [
      'color' => '/^(?:#[a-f0-9]{3,4}|#[a-f0-9]{6}|#[a-f0-9]{8}|[a-z]+|(?:rgba?|hsla?)\([0-9.,%\s\/+-]+\))$/iD',
      'font-weight' => '/^(?:normal|bold|bolder|lighter|[1-9]00)$/iD',
      'font-style' => '/^(?:normal|italic|oblique)$/iD',
      'font-size' => '/^(?:\d{1,3}(?:\.\d+)?(?:%|em|rem|px|pt)|(?:xx?-)?(?:small|large)|medium|smaller|larger)$/iD',
      'text-decoration' => '/^(?:none|underline|overline|line-through)$/iD',
    ];
    foreach (explode(';', $style) as $declaration) {
      if (trim($declaration) === '') {
        continue;
      }
      [$property, $value] = array_pad(explode(':', $declaration, 2), 2, '');
      $property = strtolower(trim($property));
      if (!isset($formats[$property]) || !preg_match($formats[$property], trim($value))) {
        throw new InvalidArgumentException("発言の装飾（{$property}）に使用できない指定があります。");
      }
    }
  }
}
