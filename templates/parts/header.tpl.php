<?php
/** @var array|null $user */
/** @var bool $isAdminPage */
?>
<header class="masthead">
  <h1><a class="brand" href="<?= h(siteUrl('index_top.php')) ?>" target="indexTop"><?= $isAdminPage ? '管理画面' : h(SITE_TITLE) ?></a></h1>
  <?php if ($user) Template::render('templates/parts/login_status', compact('user')); ?>
  <button class="menu-button" type="button" aria-controls="id-site-menu" aria-expanded="false">Menu</button>
</header>
