<article class="panel">
  <h1>管理説明書</h1>
  <p>設置時の設定は <a href="../index.html">設置マニュアル</a> をご覧ください。サイト共通の設定ファイルは <code>config.php</code> です。</p>
  <h2>管理ユーザー</h2>
  <p>自分で登録したユーザー名を <code>ADMIN_USERNAME</code> に指定します。パスワードを忘れた場合も、新しいユーザーを登録してから指定を変更します。以前のアカウントの名簿や私書は引き継がれません。</p>
  <p>「ユーザー管理」でIDとユーザー名を指定して検索できます。削除前に対象のIDと名前を確認してください。名簿とその画像も削除されますが、私書とチャットログは残ります。</p>
  <h2>表示と名簿</h2>
  <p><code>SITE_TEMPLATE</code> にテーマのファイル名を拡張子なしで指定します（例：<code>template1</code>、<code>template2</code>）。追加の指定は <code>css/user_edit.css</code> に記述します。<a href="design.php">デザイン確認</a>で表示を確認できます。</p>
  <p>本体の各機能のデザインは <code>css/themes/</code> 内の <code>template1.css</code>、<code>template2.css</code> にテーマごとにまとめています。「名簿」「お知らせ」「私書」などのコメントを目印に編集してください。</p>
  <p>各ルーム内のデザインは <code>chat_rooms/rooms/ルーム識別子/css/</code> で変更します。</p>
  <p>名簿項目は <code>CHARACTER_FIELDS</code>、選択肢は <code>CHARACTER_CHOICES</code>、ダイスで利用できる自由設定は <code>CHARACTER_DICE_FIELDS</code> で指定します。</p>
  <h2>お知らせと私書</h2>
  <p>「お知らせ登録」で記事を作成し、「お知らせ管理」から編集・削除します。本文では<a href="html_tag.php">使用可能タグ</a>を利用できます。</p>
  <p><code>SITE_LETTER_OPEN</code> は0で停止、1で公開、2で個別のみです。1に変更すると以前の受信分も公開されるのでご注意ください。</p>
  <h2>ルーム</h2>
  <p>「ルーム管理」で非掲載の部屋を含めて登録状況を確認できます。「ルーム一覧」は掲載中の部屋を表示します。管理者がささやきを閲覧できることを、あらかじめ利用者にお知らせください。</p>
</article>
