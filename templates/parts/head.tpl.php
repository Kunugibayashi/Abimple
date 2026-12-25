<?php
/** @var string $title */
/** @var string[]|null $styles */
?>
<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="<?= h(assetUrl(siteUrl('favicon.ico'))) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow,noarchive">
  <title><?= h($title) ?></title>
  <?php foreach (SiteStyles::files($styles ?? []) as $file): ?>
    <link rel="stylesheet" href="<?= h(assetUrl(siteUrl($file))) ?>">
  <?php endforeach; ?>
  <script defer src="<?= h(assetUrl(siteUrl('assets/js/user_edit.js'))) ?>"></script>
  <script defer src="<?= h(assetUrl(siteUrl('js/form.js'))) ?>"></script>
</head>
