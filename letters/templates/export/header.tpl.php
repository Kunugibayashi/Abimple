<?php
/** @var string $heading */
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h(SITE_TITLE) ?>　<?= h($heading) ?></title>
  <?php Template::render('templates/parts/export_styles', ['feature' => 'letters']); ?>
</head>
<body>
  <main class="page letters">
    <h1><?= h(SITE_TITLE) ?>　<?= h($heading) ?></h1>
