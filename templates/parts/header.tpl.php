<header class="masthead">
  <h1><a class="brand" href="<?= h(siteUrl('index_top.php')) ?>" target="indexTop"><?= $isAdminPage ? '管理画面' : h(SITE_TITLE) ?></a></h1>
  <?php Template::render('templates/parts/login_status', compact('user')); ?>
  <button class="menu-button" type="button" aria-controls="site-menu" aria-expanded="false"><?= $isAdminPage ? 'Menu' : 'メニュー' ?></button>
</header>
