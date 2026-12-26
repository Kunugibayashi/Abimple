<?php foreach (SiteStyles::files() as $file): ?>
  <link rel="stylesheet" href="css/<?= h(basename($file)) ?>">
<?php endforeach; ?>
