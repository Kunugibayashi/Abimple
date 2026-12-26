<?php
/** @var RoomContext $context */
/** @var array|null $top */
if ($top): ?>
  <?php [$settings, $participants, $logs, $online] = $top; ?>
  <div class="watch-logs">
    <h2 class="log-heading"><?php require $context->part('guide'); ?><small>ログ表示100行<br>ログ更新60秒</small></h2>
    <p id="id-log-error" role="alert"></p>
    <?php if (CHAT_ROOM_SHOW_ONLINE === 1 && empty($viewersInMenu)): ?>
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
