<article class="panel">
  <h1>デザイン確認ページ</h1>
  <p>選択中のテーマ　<code><?= h(SITE_TEMPLATE) ?></code></p>
  <h2>見出しと本文</h2>
  <p>本文の文字色と行間、<strong>強調した文字</strong>、<a href="manual.php">管理説明書へのリンク</a>の表示例です。</p>
  <p class="note">補足説明の表示例です。</p>
  <?php Template::render('templates/parts/messages', [
    'success' => '登録完了のお知らせの表示例です。',
    'errors' => ['入力エラーの表示例です。'],
  ]); ?>
  <h2>新着情報</h2>
  <div class="news-row">
    <?php Template::render('templates/parts/date', ['date' => gmdate('Y-m-d H:i:s')]); ?>
    <a href="#id-sample-list">1　お知らせの例</a>
  </div>
  <h2 id="id-sample-list">検索と一覧</h2>
  <div class="actions"><label>検索語<input type="search"></label><button type="button">検索</button></div>
  <table>
    <thead><tr><th>ID</th><th>名前</th><th>一言</th></tr></thead>
    <tbody><tr><td>1</td><td>サンプル</td><td>こんにちは。</td></tr></tbody>
  </table>
  <?php Template::render('templates/parts/pagination', ['page' => 2, 'pageCount' => 3, 'total' => 30]); ?>
  <h2>入力欄とボタン</h2>
  <p class="note">表示確認用です。入力した内容は保存されません。</p>
  <label>名前<input type="text" value="サンプル"></label>
  <label>パスワード<input type="password" autocomplete="new-password"></label>
  <label><input type="radio" name="example" checked>公開</label>
  <label><input type="radio" name="example">非公開</label>
  <label>選択欄<select><option>項目1</option><option>項目2</option></select></label>
  <label>本文<textarea rows="3">本文の入力例です。</textarea></label>
  <div class="actions">
    <button type="button" disabled>登録</button>
    <button type="button" class="delete-account" disabled>削除</button>
  </div>
  <nav class="actions">
    <a class="button" href="<?= h(siteUrl('index.php')) ?>" target="_top">サイトトップへ</a>
  </nav>
</article>
