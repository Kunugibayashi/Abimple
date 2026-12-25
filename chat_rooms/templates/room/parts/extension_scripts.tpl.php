<?php
/** @var array[] $extensions */
if ($extensions): ?>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/extension.js'))) ?>"></script>
  <?php foreach ($extensions as $item): ?>
    <?php foreach ($item['js'] as $url => $file): ?>
      <script src="<?= h(assetUrl($url)) ?>"></script>
    <?php endforeach; ?>
  <?php endforeach; ?>
<?php endif; ?>
