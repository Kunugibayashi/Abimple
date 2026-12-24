<!doctype html>
<html lang="ja">
<?php require __DIR__ . '/parts/header.tpl.php'; ?>
<body class="room">
  <main class="room-top">
    <h1><?= h($extensions[0]['name']) ?></h1>
    <p><a href="<?= h($context->visitUrl('room_chat', $entry)) ?>">通常チャットに戻る</a></p>
    <?php $screenId = $extensions[0]['id']; ?>
    <?php require __DIR__ . '/parts/chat_form.tpl.php'; ?>
    <?php require __DIR__ . '/parts/exit_form.tpl.php'; ?>
    <section class="extension-panel"><?= $extensions[0]['html'] ?></section>
    <div id="id-room-live">
      <?php require __DIR__ . '/parts/live.tpl.php'; ?>
    </div>
  </main>
  <script src="<?= h(assetUrl('../js/chat_log.js')) ?>"></script>
  <script src="<?= h(assetUrl('../js/heartbeat.js')) ?>"></script>
  <script src="<?= h(assetUrl('../js/chat.js')) ?>"></script>
  <?php require __DIR__ . '/parts/extension_scripts.tpl.php'; ?>
</body>
</html>
