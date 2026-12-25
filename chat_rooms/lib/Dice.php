<?php
declare(strict_types=1);

// 各室の lib/ にコピーして編集できます。同じリクエストで別室の定義と競合しないようにします。
return new class
{
  private function variables(array $character): array
  {
    $variables = [];
    foreach (CHARACTER_DICE_FIELDS as $field) {
      if (preg_match('/^free_[1-9]$/D', $field) && isset(CHARACTER_FIELDS[$field])) {
        $variables['{' . CHARACTER_FIELDS[$field][0] . '}'] = (int) ($character[$field] ?? 0);
      }
    }
    return $variables;
  }

  private function checkPair(string $command, string $open, string $close): void
  {
    $inside = false;
    foreach (str_split($command) as $letter) {
      if ($letter === $open || $letter === $close) {
        if ($inside === ($letter === $open)) {
          throw new InvalidArgumentException($open . $close . ' が正しく閉じていません。');
        }
        $inside = !$inside;
      }
    }
    if ($inside) {
      throw new InvalidArgumentException($open . $close . ' が正しく閉じていません。');
    }
  }

  public function play(string $input, array $character): string
  {
    if (mb_strlen($input) > 200) {
      throw new InvalidArgumentException('ダイスは200文字以内で入力してください。');
    }
    [$command, $comment] = array_pad(preg_split('/[\s　]+/u', $input, 2), 2, '');
    if ($command === '') {
      throw new InvalidArgumentException('ダイス目が入力されていません。');
    }
    $this->checkPair($command, '(', ')');
    $this->checkPair($command, '{', '}');
    $variables = $this->variables($character);
    $process = '';
    // 出目は1回だけ抽選し、表示用と計算用の両方に使用する。
    $formula = '';
    $parts = preg_split('/(\{[^{}]*\}|\d+d\d+|\d+)/i', $command, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    $invalid = [];
    $unknown = [];
    foreach ($parts as $part) {
      if ($part[0] === '{' && !isset($variables[$part])) {
        $unknown[] = $part;
      } elseif (preg_match('/^(\d+)d(\d+)$/iD', $part, $match)
          && !DiceExpression::inRange((int) $match[1], (int) $match[2])) {
        $invalid[] = $part;
      }
    }
    if ($invalid) {
      throw new InvalidArgumentException(implode(', ', $invalid) . 'は利用可能ダイス範囲外です。ダイス値の最大は 10d100 です。');
    }
    if ($unknown) {
      throw new InvalidArgumentException(implode(', ', $unknown) . 'は使用できません。');
    }
    $previousNumber = false;
    foreach ($parts as $part) {
      $isNumber = true;
      if ($part[0] === '{') {
        $process .= $variables[$part];
        $formula .= $variables[$part];
      } elseif (preg_match('/^(\d+)d(\d+)$/iD', $part, $match)) {
        $rolls = DiceExpression::roll((int) $match[1], (int) $match[2]);
        $total = array_sum($rolls);
        $process .= $total . '[' . implode(', ', $rolls) . ']';
        $formula .= $total;
      } else {
        $isNumber = ctype_digit($part);
        if (!$isNumber && preg_match('/[^+*\/()=<>-]/', $part)) {
          throw new InvalidArgumentException('計算式が正しくありません。使用不可な文字が含まれています。');
        }
        $process .= $part;
        $formula .= $part;
      }
      if ($isNumber && $previousNumber) {
        throw new InvalidArgumentException('計算式が正しくありません。');
      }
      $previousNumber = $isNumber;
    }
    $comparison = preg_split('/(>=|<=|>|<|=)/', $formula, -1, PREG_SPLIT_DELIM_CAPTURE);
    $left = DiceExpression::calculate($comparison[0]);
    $display = '<span class="dice">' . h($command . ($comment === '' ? '' : ' ' . $comment))
      . ' ＞ ' . h($process) . ' ＞ ' . h((string) $left);
    if (count($comparison) === 3) {
      $operator = $comparison[1];
      $right = DiceExpression::calculate($comparison[2]);
      $success = match ($operator) {
        '>=' => $left >= $right, '<=' => $left <= $right, '>' => $left > $right,
        '<' => $left < $right, '=' => $left == $right,
      };
      $display .= h($operator . $right) . ' ＞ ' . ($success
        ? '<span class="dice-success">成功</span>' : '<span class="dice-fail">失敗</span>');
    } elseif (count($comparison) !== 1) {
      throw new InvalidArgumentException('比較演算子は1つだけ指定してください。');
    }
    return $display . '</span>';
  }
};
