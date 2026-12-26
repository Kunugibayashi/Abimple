<article class="panel reference-guide">
  <h1>HTMLタグについて</h1>
  <p>HTMLタグは「HTML可」と記載されている項目のみに使用可能です。<br>
    記載されているタグ以外は使用できません。<br>
    使用例以外の書き方については、Web上のCSSリファレンスを参照してください。<br>
    お知らせ本文では、改行はそのまま表示されます。</p>
  <h2>使用可能タグ一覧</h2>
  <div class="table-wrap">
    <table class="guide-table tag-list">
      <thead><tr><th>役割</th><th>タグ名</th><th>見え方</th><th>使用例</th></tr></thead>
      <tbody>
        <?php foreach ([
          ['ルビ用', 'ruby, rp, rt', '<ruby>Abimple<rp>（</rp><rt>あびぷる</rt><rp>）</rp></ruby>'],
          ['装飾用', 'span', '<span style="font-weight:bold;">装飾</span>'],
        ] as [$role, $tag, $example]): ?>
          <tr><td><?= h($role) ?></td><td><?= h($tag) ?></td><td><?= InformationMessage::format($example) ?></td><td><code><?= h($example) ?></code></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <h2>タグ使用例</h2>
  <p>お知らせでは span の style に文字色、背景色、太さ、大きさ、斜体、下線や取り消し線を指定できます。span と div には class を指定する書き方もあります。</p>
  <div class="table-wrap">
    <table class="guide-table tag-examples">
      <thead><tr><th>見え方</th><th>使用例</th></tr></thead>
      <tbody>
        <?php foreach (['font-weight:bold;', 'font-style:oblique;', 'text-decoration:line-through;', 'text-decoration:underline;',
          'font-size:50%;', 'font-size:150%;', 'color:red;', 'background-color:#ffff00;', 'color:teal; font-weight:bold;'] as $style): ?>
          <?php $example = '<span style="' . $style . '">サンプル</span>'; ?>
          <tr><td><?= InformationMessage::format($example) ?></td><td><code><?= h($example) ?></code></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</article>
