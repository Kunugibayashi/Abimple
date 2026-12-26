<?php
/** @var RoomContext $context */
/** @var array[] $logs */
?>
<section class="chat-log" aria-label="チャットログ">
  <p id="id-empty-log"<?= $logs ? ' hidden' : '' ?>>発言はありません。</p>
  <div id="id-log-records">
    <?php foreach ($logs as $log): ?>
      <?php require $context->part('message'); ?>
    <?php endforeach; ?>
  </div>
</section>
