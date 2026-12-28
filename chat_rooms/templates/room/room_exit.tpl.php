<?php
/** @var RoomContext $context */
/** @var int $exitType */
/** @var string $notice */
/** @var array|null $top */
/** @var array<string, string>|null $extensionStyles */
?>
<!doctype html>
<html lang="ja">
<?php if ($top): ?>
  <?php $settings = $top[0]; require $context->part('header'); ?>
<?php else: ?>
  <?php Template::render('templates/parts/head', ['title' => '退室']); ?>
<?php endif; ?>
<body class="room">
  <main class="room-top">
    <?php $viewersInMenu = $top && CHAT_ROOM_SHOW_ONLINE === 1; ?>
    <?php if ($viewersInMenu): ?>
      <div class="room-links" id="id-viewers"<?= $top[3] === null ? ' hidden' : '' ?>>閲覧者：<span id="id-onlinecount"><?= h($top[3]) ?></span>人</div>
    <?php endif; ?>
    <div class="watch-controls exit-controls" id="id-chat-controls">
      <section class="panel">
        <p class="success">退室しました。</p>
        <?php if ($notice !== ''): ?><p><?= h($notice) ?></p><?php endif; ?>
        <nav class="page-back-wrap">
          <a class="button" href="<?= h($context->url('room_top')) ?>">トップに戻る</a>
        </nav>
      </section>
    </div>
    <?php require $context->part('watch'); ?>
  </main>
</body>
</html>
