<?php
/** @var array $character */
/** @var array<string, array{string, int, bool}> $fields */
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($character['full_name']) ?></title>
  <?php Template::render('templates/parts/export_styles', ['feature' => 'characters']); ?>
</head>
<body>
  <main class="page">
    <h1><?= h($character['full_name']) ?></h1>
    <?php Template::render('characters/templates/parts/profile', compact('character', 'fields')); ?>
    <a href="index.html">一覧に戻る</a>
  </main>
</body>
</html>
