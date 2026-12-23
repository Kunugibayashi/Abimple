<?php
declare(strict_types=1);

// 数値・四則演算・括弧だけを対象に、乗除を加減より先に計算する。
final class DiceExpression
{
  private int $position = 0;

  private function __construct(private readonly string $formula)
  {
  }

  public static function calculate(string $formula): int|float
  {
    $parser = new self($formula);
    $value = $parser->sum();
    if ($parser->position !== strlen($formula) || !is_finite($value)) {
      throw new InvalidArgumentException('計算式が正しくありません。');
    }
    return $value;
  }

  private function next(): string
  {
    return $this->formula[$this->position] ?? '';
  }

  private function sum(): int|float
  {
    $total = $this->product();
    while (in_array($this->next(), ['+', '-'], true)) {
      $operator = $this->formula[$this->position++];
      $right = $this->product();
      $total = $operator === '+' ? $total + $right : $total - $right;
    }
    return $total;
  }

  private function product(): int|float
  {
    $total = $this->number();
    while (in_array($this->next(), ['*', '/'], true)) {
      $operator = $this->formula[$this->position++];
      $right = $this->number();
      if ($operator === '/' && $right == 0) {
        throw new InvalidArgumentException('0で割ることはできません。');
      }
      $total = $operator === '*' ? $total * $right : $total / $right;
    }
    return $total;
  }

  private function number(): int|float
  {
    $sign = 1;
    if (in_array($this->next(), ['+', '-'], true)) {
      $sign = $this->formula[$this->position++] === '-' ? -1 : 1;
    }
    if ($this->next() === '(') {
      $this->position++;
      $value = $this->sum();
      if ($this->next() !== ')') {
        throw new InvalidArgumentException('() が正しく閉じていません。');
      }
      $this->position++;
      return $sign * $value;
    }
    $length = strspn($this->formula, '0123456789', $this->position);
    if (!$length) {
      throw new InvalidArgumentException('計算式が正しくありません。');
    }
    $value = substr($this->formula, $this->position, $length);
    $this->position += $length;
    return $sign * $value;
  }

  public static function inRange(int $count, int $sides): bool
  {
    return $count >= 1 && $count <= 10 && $sides >= 1 && $sides <= 100;
  }

  public static function roll(int $count, int $sides): array
  {
    if (!self::inRange($count, $sides)) {
      throw new InvalidArgumentException('利用可能ダイス範囲外です。ダイス値の最大は 10d100 です。');
    }
    $rolls = [];
    for ($index = 0; $index < $count; $index++) {
      $rolls[] = random_int(1, $sides);
    }
    return $rolls;
  }
}
