<?php
/** @var RoomContext $context */
/** @var int $exitType */
/** @var string $notice */
/** @var array|null $top */
?>
<!doctype html>
<html lang="ja">
<?php if ($top): ?>
  <?php $settings = $top[0]; require __DIR__ . '/parts/header.tpl.php'; ?>
<?php else: ?>
  <?php Template::render('templates/parts/head', ['title' => '退室']); ?>
<?php endif; ?>
<body class="room">
  <main class="room-top">
    <div class="watch-controls">
      <section class="panel">
        <h1><?php require __DIR__ . '/parts/guide.tpl.php'; ?>　退室しました。</h1>
        <?php if ($notice !== ''): ?><p><?= h($notice) ?></p><?php endif; ?>
        <nav class="actions">
          <a href="<?= h($context->url('room_top')) ?>">ルームトップへ</a>
          <a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>">ルーム一覧へ</a>
        </nav>
      </section>
    </div>
    <?php require __DIR__ . '/parts/watch.tpl.php'; ?>
  </main>
</body>
</html>
