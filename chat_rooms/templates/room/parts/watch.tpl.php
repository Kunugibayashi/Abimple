<?php
/** @var RoomContext $context */
/** @var array|null $top */
/** @var bool $viewersInMenu */
if ($top): ?>
  <?php [$settings, $participants, $logs, $online] = $top; ?>
  <div id="id-chat-divider" class="chat-divider" role="separator" tabindex="0"
       aria-orientation="horizontal" aria-controls="id-chat-controls" aria-label="上部の高さ"
       title="上下にドラッグ、または上下キーで高さを変更"></div>
  <div class="watch-logs">
    <h2 class="log-heading">
      <?php require $context->part('guide'); ?>
      <small><strong>ログ表示</strong>100行<br><strong>ログ更新</strong>60秒</small>
    </h2>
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
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/chat_divider.js'))) ?>"></script>
<?php endif; ?>
