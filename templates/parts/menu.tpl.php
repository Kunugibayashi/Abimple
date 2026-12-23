<nav aria-label="メインメニュー" class="menu" id="site-menu">
  <h2>World</h2>
  <a href="<?= h(siteUrl('world/src/world.php')) ?>" target="indexTop">世界観</a>
  <a href="<?= h(siteUrl('world/src/rule.php')) ?>" target="indexTop">利用規約</a>
  <a href="<?= h(siteUrl('world/src/qa.php')) ?>" target="indexTop">Q&amp;A</a>
  <h2>Site</h2>
  <a href="<?= h(siteUrl('index_top.php')) ?>" target="indexTop">サイトトップ</a>
  <a href="<?= h(siteUrl('information/src/list.php')) ?>" target="indexTop">お知らせ</a>
  <?php if ($user): ?>
    <a href="<?= h(siteUrl('users/src/my_list.php')) ?>" target="indexTop">ユーザー管理</a>
    <a href="<?= h(siteUrl('users/src/logout.php')) ?>" target="indexTop">ログアウト</a>
  <?php else: ?>
    <a href="<?= h(siteUrl('users/src/signup.php')) ?>" target="indexTop">ユーザー登録</a>
    <a href="<?= h(siteUrl('users/src/login.php')) ?>" target="indexTop">ログイン</a>
  <?php endif; ?>
  <h2>NameList</h2>
  <a href="<?= h(siteUrl('characters/src/list.php')) ?>" target="indexTop">名簿</a>
  <?php if ($user): ?>
    <a href="<?= h(siteUrl('characters/src/signup.php')) ?>" target="indexTop">名簿登録</a>
    <a href="<?= h(siteUrl('characters/src/my_list.php')) ?>" target="indexTop">名簿管理</a>
  <?php else: ?>
    <span class="menu-nolink">名簿登録</span>
    <span class="menu-nolink">名簿管理</span>
  <?php endif; ?>
  <h2>Room</h2>
  <a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>" target="indexTop">ルーム一覧</a>
  <a href="<?= h(siteUrl('chat_rooms/src/entry_exit_history_list.php')) ?>" target="indexTop">入退室履歴</a>
  <a href="<?= h(siteUrl('chat_log_html/src/list.php')) ?>" target="indexTop">ログ倉庫</a>
  <?php if (Letter::isEnabled()): ?>
    <h2>Letter</h2>
    <?php if (SITE_LETTER_OPEN === 1): ?>
      <a href="<?= h(siteUrl('letters/src/public_list.php')) ?>" target="indexTop">公開私書箱</a>
    <?php endif; ?>
    <?php if ($user): ?>
      <a href="<?= h(siteUrl('letters/src/inbox_my_list.php')) ?>" target="indexTop">受信箱</a>
      <a href="<?= h(siteUrl('letters/src/outbox_my_list.php')) ?>" target="indexTop">送信箱</a>
    <?php else: ?>
      <span class="menu-nolink">受信箱</span>
      <span class="menu-nolink">送信箱</span>
    <?php endif; ?>
  <?php endif; ?>
</nav>
