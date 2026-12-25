<?php
/** @var string $feature */
foreach (SiteStyles::files([$feature . '/css/' . $feature . '.css']) as $file): ?>
  <link rel="stylesheet" href="css/<?= h(basename($file)) ?>">
<?php endforeach; ?>
