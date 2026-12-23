<!doctype html>
<html lang="ja">
<?php Template::render('templates/parts/head', compact('title', 'styles')); ?>
<body>
  <main class="page">
    <?php Template::render($templatePath, $pageData); ?>
  </main>
</body>
</html>
