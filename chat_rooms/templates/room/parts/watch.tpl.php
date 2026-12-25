<?php
/** @var RoomContext $context */
/** @var array|null $top */
if ($top): ?>
  <?php [, $participants, $logs, $online] = $top; ?>
  <div class="watch-logs">
    <p>ログ表示　100行　ログ更新　60秒</p>
    <p id="id-log-error" role="alert"></p>
    <?php if (CHAT_ROOM_SHOW_ONLINE === 1): ?>
      <p id="id-viewers">閲覧者　<span id="id-onlinecount"><?= h($online) ?></span>人</p>
    <?php endif; ?>
    <div id="id-room-live" data-watch="guest" data-url="<?= h($context->url('chat_log_list', 'api')) ?>"
         data-token="<?= h(Csrf::token(RoomEntry::token($context, 'watch', 0))) ?>">
      <?php require $context->part('members'); ?>
      <?php require $context->part('chat_log'); ?>
    </div>
  </div>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/chat_log.js'))) ?>"></script>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/heartbeat.js'))) ?>"></script>
<?php endif; ?>
