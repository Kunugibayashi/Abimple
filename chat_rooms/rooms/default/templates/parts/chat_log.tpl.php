<?php
/** @var array[] $logs */
?>
<section class="chat-log">
  <h2>チャットログ</h2>
  <p id="id-empty-log"<?= $logs ? ' hidden' : '' ?>>発言はありません。</p>
  <div id="id-log-records">
    <?php foreach ($logs as $log): ?>
      <?php require __DIR__ . '/message.tpl.php'; ?>
    <?php endforeach; ?>
  </div>
</section>
