<?php
/** @var array|null $user */
/** @var bool $isAdminPage */
?>
<footer>
  <nav class="footer-links" aria-label="フッターメニュー">
    <?php if ($isAdminPage): ?>
      <a href="<?= h(siteUrl('index.php')) ?>">サイトトップ</a>
    <?php else: ?>
      <a href="<?= h(siteUrl('index_top.php')) ?>" target="indexTop">サイトトップ</a>
    <?php endif; ?>
    <?php if (!$isAdminPage && Administrator::isAdmin($user)): ?>
      <a href="<?= h(siteUrl('admin.php')) ?>">管理画面</a>
    <?php endif; ?>
    <a href="<?= h(siteUrl('manual/index.html')) ?>" target="indexTop">設置マニュアル</a>
    <?php if ($user): ?>
      <a href="<?= h(siteUrl('users/src/logout.php')) ?>" target="indexTop">ログアウト</a>
    <?php else: ?>
      <a href="<?= h(siteUrl('users/src/login.php')) ?>" target="indexTop">ログイン</a>
    <?php endif; ?>
  </nav>
  <?php Template::render('templates/parts/copyright'); ?>
</footer>
