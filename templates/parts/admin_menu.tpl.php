<nav aria-label="管理メニュー" id="id-site-menu" class="menu">
  <div class="menu-group">
    <h2>Manual</h2>
    <div class="menu-items">
      <a href="<?= h(siteUrl('manual/src/manual.php')) ?>" target="indexTop">管理説明書</a>
      <a href="<?= h(siteUrl('manual/src/design.php')) ?>" target="indexTop">デザイン確認</a>
    </div>
  </div>
  <div class="menu-group">
    <h2>Rule</h2>
    <div class="menu-items">
      <a href="<?= h(siteUrl('manual/src/html_tag.php')) ?>" target="indexTop">使用可能タグ</a>
      <a href="<?= h(siteUrl('manual/src/dice_info.php')) ?>" target="indexTop">ダイス記載</a>
    </div>
  </div>
  <div class="menu-group">
    <h2>Info</h2>
    <div class="menu-items">
      <a href="<?= h(siteUrl('information/src/list.php')) ?>" target="indexTop">お知らせ管理</a>
      <a href="<?= h(siteUrl('information/src/signup.php')) ?>" target="indexTop">お知らせ登録</a>
    </div>
  </div>
  <div class="menu-group">
    <h2>User</h2>
    <div class="menu-items">
      <a href="<?= h(siteUrl('users/src/list.php')) ?>" target="indexTop">ユーザー管理</a>
      <a href="<?= h(siteUrl('users/src/signup.php')) ?>" target="indexTop">ユーザー登録</a>
    </div>
  </div>
  <div class="menu-group">
    <h2>Chat</h2>
    <div class="menu-items">
      <a href="<?= h(siteUrl('chat_rooms/src/list.php')) ?>" target="indexTop">ルーム管理</a>
      <a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>" target="indexTop">ルーム一覧</a>
      <a href="<?= h(siteUrl('chat_rooms/src/entry_exit_history_list.php')) ?>" target="indexTop">入退室履歴</a>
    </div>
  </div>
  <aside class="admin-notes">
    <h2>注意事項</h2>
    <p>管理者は一般ユーザーを削除でき、名簿の非公開項目も閲覧できます。参加用のアカウントは別に用意してください。</p>
    <p>管理者がささやきも閲覧できることを、利用者にあらかじめお知らせください。</p>
  </aside>
</nav>
