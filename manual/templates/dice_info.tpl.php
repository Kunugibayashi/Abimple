<?php
/** @var string[] $variables */
?>
<article class="panel reference-guide">
  <h1>Chatダイスについて</h1>
  <p>入室後のチャット画面ではダイスを振ることが可能です。名簿の登録データも計算式に含めることができます。<br>
    管理者が使用を許可している項目は「使用可能変数」に表示されます。表示されていない場合は使用できません。</p>
  <h2>制限事項</h2>
  <div class="table-wrap">
    <table class="guide-table">
      <thead><tr><th>制限</th><th>内容</th><th>NG例</th></tr></thead>
      <tbody>
        <tr><td>コメント</td><td>最初の半角・全角スペース以降はコメントになります。式の途中に空白は入れません。</td><td>2d6 + 3 &gt;= 7</td></tr>
        <tr><td>使用可能文字</td><td>数字、d、四則演算記号、括弧、比較記号を使用できます。</td><td>1D6+10A&gt;=12</td></tr>
        <tr><td>ダイス上限</td><td>最大 10d100。</td><td>11d100</td></tr>
        <tr><td>括弧の入れ子</td><td>括弧の中に括弧を書くことはできません。</td><td>((1+2)*3)</td></tr>
        <tr><td>変数名</td><td>使用可能な項目を {} で囲んで指定します。</td><td>{未設定の項目}</td></tr>
      </tbody>
    </table>
  </div>
  <h2>使用可能変数</h2>
  <p><?= $variables ? h(implode('、', $variables)) : '使用可能な変数はありません。' ?></p>
  <h2>利用例</h2>
  <p>2d6 は6面ダイスを2個振り、出た目を合計する書き方です。</p>
  <div class="table-wrap">
    <table class="guide-table">
      <thead><tr><th>入力例</th><th>表示例</th></tr></thead>
      <tbody>
        <?php
        $examples = [
          '10d100' => '501[16, 64, 10, 60, 29, 95, 59, 81, 54, 33] ＞ 501',
          '2d6>=7 【行動判定】' => '10[5, 5]>=7 ＞ 10>=7 ＞ 成功',
          '2d6+2>=7 【行動判定】＋補正値' => '4[1, 3]+2>=7 ＞ 6>=7 ＞ 失敗',
          '2d6>=2d6 左右比較' => '7[4, 3]>=6[2, 4] ＞ 7>=6 ＞ 成功',
        ];
        if ($variables) {
          $examples['2d6+' . $variables[0] . '>=7 変数の値が3の場合'] = '10[6, 4]+3>=7 ＞ 13>=7 ＞ 成功';
        }
        foreach ($examples as $input => $result): ?>
          <tr><td><?= h($input) ?></td><td><?= h($input) ?> ＞ <?= h($result) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</article>
