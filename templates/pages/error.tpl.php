<?php
/** @var string $message */
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="<?= h(assetUrl(siteUrl('favicon.ico'))) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Abimple | 処理を中止しました</title>
</head>
<body>
  <main>
    <h1>処理を中止しました</h1>
    <p><?= h($message) ?></p>
  </main>
</body>
</html>
