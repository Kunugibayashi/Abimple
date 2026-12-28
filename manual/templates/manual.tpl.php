<article class="panel">
  <h1>管理マニュアル</h1>
  <nav class="guide-menu" aria-label="目次">
    <ul>
      <li><a href="#id-start">はじめに</a></li>
      <li><a href="#id-password">管理ユーザーのパスワードを忘れてしまったら</a></li>
      <li><a href="#id-theme">サイトのテンプレートを変更する</a></li>
      <li><a href="#id-letters">私書の公開状態を変更する</a></li>
      <li><a href="#id-entry">複数キャラクター入室可能にする</a></li>
      <li><a href="#id-bell">ベル音を変更する</a></li>
      <li><a href="#id-viewers">チャットルーム閲覧者数の表示非表示を切り替える</a></li>
      <li><a href="#id-characters">名簿の項目を変更する</a></li>
      <li><a href="#id-rooms">チャットルームを追加する</a></li>
      <li><a href="#id-extensions">拡張機能を追加・管理する</a></li>
      <li><a href="#id-settings">チャットルームの設定を変更する</a></li>
      <li><a href="#id-notices">お知らせを登録する</a></li>
    </ul>
  </nav>
  <section class="guide-section" id="id-start">
    <h2>はじめに</h2>
    <p>設置時の設定は <a href="<?= h(assetUrl(siteUrl('manual/index.html'))) ?>">設置マニュアル</a> をご覧ください。サイト共通の設定ファイルは <code>config.php</code> です。</p>
    <pre><code>const SITE_TITLE = 'サイトタイトル';
const SITE_ROOT = '/Abimple';</code></pre>
    <p>ユーザー登録後、登録したユーザー名を <code>config.php</code> の <code>ADMIN_USERNAME</code> に設定してください。このユーザーでログインすると管理画面を使用できます。</p>
    <pre><code>const ADMIN_USERNAME = 'sampleGM';</code></pre>
    <p>「ユーザー管理」でIDとユーザー名を指定して検索できます。削除前に対象のIDと名前を確認してください。名簿とその画像も削除されますが、私書とチャットログは残ります。</p>
  </section>
  <section class="guide-section" id="id-password">
    <h2>管理ユーザーのパスワードを忘れてしまったら</h2>
    <p>自分で登録したユーザー名を <code>ADMIN_USERNAME</code> に指定します。パスワードを忘れた場合も、新しいユーザーを登録してから指定を変更します。以前のアカウントの名簿や私書は引き継がれません。</p>
  </section>
  <section class="guide-section" id="id-theme">
    <h2>サイトのテンプレートを変更する</h2>
    <p><code>SITE_TEMPLATE</code> にテーマのファイル名を拡張子なしで指定します（例：<code>template1</code>、<code>template2</code>）。追加の指定は <code>css/user_edit.css</code> に記述します。<a href="design.php">デザイン確認</a>で表示を確認できます。</p>
    <p>本体の各機能のデザインは <code>css/themes/</code> 内の <code>template1.css</code>、<code>template2.css</code> にテーマごとにまとめています。「名簿」「お知らせ」「私書」などのコメントを目印に編集してください。</p>
    <p>各ルーム内のデザインは <code>chat_rooms/rooms/ルーム識別子/css/</code> で変更します。</p>
    <pre><code>const SITE_TEMPLATE = 'template2';</code></pre>
  </section>
  <section class="guide-section" id="id-letters">
    <h2>私書の公開状態を変更する</h2>
    <p><code>SITE_LETTER_OPEN</code> は0で停止、1で公開、2で個別のみです。1に変更すると以前の受信分も公開されるのでご注意ください。</p>
    <pre><code>const SITE_LETTER_OPEN = 2;</code></pre>
  </section>
  <section class="guide-section" id="id-entry">
    <h2>複数キャラクター入室可能にする</h2>
    <p>異なるキャラクターで複数入室できる人を設定します。1 は管理ユーザーのみ、0 は全員です。同じキャラクターで複数のルームには入室できません。</p>
    <pre><code>const CHAT_MULTI_ENTRY_MODE = 0;</code></pre>
  </section>
  <section class="guide-section" id="id-bell">
    <h2>ベル音を変更する</h2>
    <p>使用する音声ファイルを <code>assets/sound/</code> に置き、拡張子を含めたファイル名を指定してください。</p>
    <pre><code>const CHAT_SOUND_FILE = 'pipipi.mp3';</code></pre>
  </section>
  <section class="guide-section" id="id-viewers">
    <h2>チャットルーム閲覧者数の表示非表示を切り替える</h2>
    <p>1 で閲覧者数を表示し、0 で非表示にします。</p>
    <pre><code>const CHAT_ROOM_SHOW_ONLINE = 1;</code></pre>
  </section>
  <section class="guide-section" id="id-characters">
    <h2>名簿の項目を変更する</h2>
    <p>名簿項目は <code>CHARACTER_FIELDS</code>、選択肢は <code>CHARACTER_CHOICES</code>、ダイスで利用できる自由設定は <code>CHARACTER_DICE_FIELDS</code> で指定します。</p>
    <p>初期設定では自由設定1～5はラジオボタン、6～15はセレクトボックス、16～20はテキストボックス、21～25はテキストエリアです。ダイスに使えるのは1～20です。</p>
    <p>例として自由設定20を「攻撃力」という名前で表示し、ダイスの計算式で使えるようにする場合は、それぞれの配列の該当行を変更します。</p>
    <pre><code>// CHARACTER_FIELDS
'free_20' =&gt; ['攻撃力', 20, true],

// CHARACTER_DICE_FIELDS
'free_20' =&gt; true,</code></pre>
    <p>名簿に数値を登録すると、<a href="dice_info.php">ダイス</a>に <code>2d6+{攻撃力}</code> のように指定できます。</p>
  </section>
  <section class="guide-section" id="id-rooms">
    <h2>チャットルームを追加する</h2>
    <p>「ルーム管理」の「新規チャットルーム追加」で、roomdir（ディレクトリ名）、一覧に表示するか、表示順序を設定して登録します。<code>chat_rooms/rooms/default/</code> が新しいルームに複製されます。</p>
    <p>「ルーム管理」で非掲載の部屋を含めて登録状況を確認できます。「ルーム一覧」は掲載中の部屋を表示します。管理者がささやきを閲覧できることを、あらかじめ利用者にお知らせください。</p>
  </section>
  <section class="guide-section" id="id-extensions">
    <h2>拡張機能を追加・管理する</h2>
    <p>拡張機能の説明書で動作環境と事前設定を確認してから、使いたいルームの <code>extensions/</code> に拡張機能のフォルダを置きます。本体が自動で認識するので、有効化のための登録操作は不要です。</p>
    <p>「ルーム管理」で確認した <code>roomdir</code> が <code>arena</code> の場合、配置先は <code>chat_rooms/rooms/arena/extensions/</code> です。新しいルームにあらかじめ入れておく場合は、ひな形の <code>chat_rooms/rooms/default/extensions/</code> に置きます。作成済みのルームには反映されません。</p>
    <p>フォルダの配置例は、設置マニュアルの「<a href="<?= h(assetUrl(siteUrl('manual/index.html'))) ?>#id-extensions">ルームに拡張機能を追加する</a>」をご覧ください。</p>
    <p><strong>導入の確認と設定の変更</strong></p>
    <p>「ルーム管理」から対象のルームの「管理画面へ」を開きます。キャラクターで入室する必要はありません。</p>
    <ul>
      <li>設定画面がある場合は「拡張機能」欄の「拡張機能名の設定」を押して変更します。設定画面がない場合は名前だけが表示されます。</li>
      <li>名前もボタンも表示されない場合は、配置先と、拡張機能のフォルダの直下に <code>extension.php</code> があるかを確認してください。</li>
      <li>ルームトップのヘッダーには、拡張機能が指定した説明リンクのうち閲覧できるものだけが表示されます。</li>
    </ul>
    <p><strong>取り外しと保存データ</strong></p>
    <p>対象ルームの <code>extensions/</code> から、取り外す機能のフォルダだけを外へ移します。保存データは残るため、同じ識別名で再設置するときは既存のデータに対応する版を使ってください。</p>
    <p><strong class="point">ルームを削除すると、取り外した拡張機能も含めて、そのルーム専用のデータが削除されます。</strong>サイト全体で共有しているデータは残ります。</p>
  </section>
  <section class="guide-section" id="id-settings">
    <h2>チャットルームの設定を変更する</h2>
    <p>各ルームの管理画面で、タイトル、説明、トップとログのデザイン、公開区分、文字色、背景色、おみくじ、山札などを設定し、「更新」を押してください。</p>
  </section>
  <section class="guide-section" id="id-notices">
    <h2>お知らせを登録する</h2>
    <p>「お知らせ登録」で記事を作成し、「お知らせ管理」から編集・削除します。本文では<a href="html_tag.php">使用可能タグ</a>を利用できます。</p>
  </section>
</article>
