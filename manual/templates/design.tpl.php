<article class="panel">
  <h1>デザイン確認ページ</h1>
  <p>おおまかなデザインの確認が可能です。テンプレート選択の目安にしてください。</p>
  <p>選択中のテーマ　<code><?= h(SITE_TEMPLATE) ?></code></p>
  <h2>見出しと本文</h2>
  <p>本文の文字色と行間、<strong>強調した文字</strong>、<a href="manual.php">管理マニュアルへのリンク</a>の表示例です。</p>
  <p class="note">補足説明の表示例です。</p>
  <?php Template::render('templates/parts/messages', [
    'success' => '登録完了のお知らせの表示例です。',
    'errors' => ['入力エラーの表示例です。'],
  ]); ?>
  <dl class="profile">
    <dt>項目名</dt><dd>項目内容の表示</dd>
    <dt>項目名</dt><dd>項目内容の表示</dd>
    <dt class="long-label">テキストエリア項目</dt><dd>詳細文。</dd>
  </dl>
  <div class="information-view">
    <h2>お知らせタイトル</h2>
    <div class="information-message">詳細文。</div>
  </div>
  <?php Template::render('letters/templates/parts/message', ['letter' => [
    'id' => 1, 'title' => '管理人から管理人へ', 'to_full_name' => '管理人', 'from_full_name' => '管理人',
    'created_at' => '2022-03-06 07:54:44', 'message' => 'てすとです。',
  ]]); ?>
  <h2>新着情報</h2>
  <div class="news-row">
    <?php Template::render('templates/parts/date', ['date' => gmdate('Y-m-d H:i:s')]); ?>
    <a href="#id-sample-list">1　お知らせの例</a>
  </div>
  <h2 id="id-sample-list">検索と一覧</h2>
  <div class="actions"><label>検索語<input type="search"></label><button type="button">検索</button></div>
  <div class="table-wrap">
    <table class="admin-table">
      <thead><tr><th>操作</th><th>ID</th><th>ユーザー名</th><th>作成日</th><th>更新日</th></tr></thead>
      <tbody>
        <?php for ($row = 1; $row <= 3; $row++): ?>
          <tr>
            <td><button type="button">編集</button> <button type="button" class="delete-account">削除</button></td>
            <td><?= h($row) ?></td><td>username</td><td>2022-03-06 16:54:44</td><td>2022-03-06 16:54:44</td>
          </tr>
        <?php endfor; ?>
      </tbody>
    </table>
  </div>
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
  <h1>h1タイトル</h1>
  <h2>h2タイトル</h2>
  <h3>h3タイトル</h3>
  <nav class="page-back-wrap">
    <a class="button" href="<?= h(siteUrl('index.php')) ?>" target="_top">サイトトップへ</a>
  </nav>
</article>
