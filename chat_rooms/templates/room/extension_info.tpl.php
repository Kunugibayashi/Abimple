<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var array $extension */
/** @var string $html */
/** @var string $page */
?>
<!doctype html>
<html lang="ja">
<?php require $context->part('header'); ?>
<body class="room">
  <main class="extension-info">
    <?= $html ?>
    <nav class="room-links">
      <?php if ($page === 'admin' && isset($extension['guide_url'])): ?>
        <a href="<?= h($extension['guide_url']) ?>">説明ページへ</a>
      <?php endif; ?>
      <a href="<?= h($extension['top_url']) ?>">ルームトップへ</a>
    </nav>
  </main>
</body>
</html>
