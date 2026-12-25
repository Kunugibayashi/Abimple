<?php
/** @var string[] $variables */
?>
<article class="panel">
  <h1>ダイス記載</h1>
  <p><code>2d6</code> は6面ダイスを2個振り、出た目を合計する書き方です。</p>
  <h2>制限事項</h2>
  <ul>
    <li>半角・全角の最初の空白以降はコメントです。式の途中には空白を入れません。</li>
    <li>数字、d、四則演算記号、括弧、比較記号を使えます。括弧の入れ子はできません。</li>
    <li>ダイスの上限は 10d100 です。変数は使用可能な項目を波括弧で囲みます。</li>
  </ul>
  <h2>使用可能変数</h2>
  <p><?= $variables ? h(implode('、', $variables)) : '使用可能な変数はありません。' ?></p>
  <h2>利用例</h2>
  <p><code>2d6+2&gt;=7　行動判定</code>　出た目の合計に2を加え、7以上で成功します。</p>
  <p><code>2d6&gt;=2d6</code>　左右の合計を比較します。</p>
  <?php if ($variables): ?>
    <p><code>2d6+<?= h($variables[0]) ?>&gt;=7</code>　名簿の値を加えて判定します。</p>
  <?php endif; ?>
</article>
