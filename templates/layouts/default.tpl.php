<?php
/** @var string $title */
/** @var string[] $styles */
/** @var string $templatePath */
/** @var array $pageData */
?>
<!doctype html>
<html lang="ja">
<?php Template::render('templates/parts/head', compact('title', 'styles')); ?>
<body>
  <main class="page<?= $templatePath === 'templates/pages/top' ? ' site-top' : '' ?>">
    <?php Template::render($templatePath, $pageData); ?>
  </main>
</body>
</html>
