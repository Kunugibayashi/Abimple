<?php
/** @var array|null $user */
/** @var bool $isAdminPage */
?>
<!doctype html>
<html lang="ja">
<?php Template::render('templates/parts/head', ['title' => $isAdminPage ? SITE_TITLE . '管理画面' : SITE_TITLE]); ?>
<body class="site<?= $isAdminPage ? ' admin-site' : '' ?>">
  <?php Template::render('templates/parts/header', compact('user', 'isAdminPage')); ?>
  <div class="workspace">
    <?php Template::render($isAdminPage ? 'templates/parts/admin_menu' : 'templates/parts/menu', compact('user')); ?>
    <iframe title="メインコンテンツ" id="id-index-top" name="indexTop" src="<?= h(siteUrl('index_top.php')) ?>"></iframe>
  </div>
  <?php Template::render('templates/parts/footer', compact('user', 'isAdminPage')); ?>
  <?php if ($isAdminPage): ?>
    <script src="<?= h(assetUrl(siteUrl('js/jquery_3_6_0.min.js'))) ?>"></script>
    <script src="<?= h(assetUrl(siteUrl('js/admin_menu.js'))) ?>"></script>
  <?php endif; ?>
  <script src="<?= h(assetUrl(siteUrl('js/menu.js'))) ?>"></script>
</body>
</html>
