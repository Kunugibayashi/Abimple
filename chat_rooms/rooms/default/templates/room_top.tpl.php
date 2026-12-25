<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var int|null $online */
/** @var array<int, array{full_name: string, character_id?: int, color?: string, background_color?: string}> $participants */
/** @var array[] $logs */
/** @var bool $isAdmin */
?>
<!doctype html>
<html lang="ja">
<?php require __DIR__ . '/parts/header.tpl.php'; ?>
<body class="room room-entrance">
  <main class="room-top">
    <div class="entrance-info">
      <header class="room-title">
        <span><?= [0 => '公開', 1 => 'シークレット', 2 => 'キーワード'][$settings['secret_type']] ?></span>
        <h1><?php require __DIR__ . '/parts/guide.tpl.php'; ?></h1>
        <?php require __DIR__ . '/parts/extensions.tpl.php'; ?>
      </header>
      <div class="entrance-details">
        <p class="room-guide"><?= nl2br(h($settings['guide'])) ?></p>
        <p id="id-log-error" role="alert"></p>
        <?php if (CHAT_ROOM_SHOW_ONLINE === 1): ?>
          <p id="id-viewers"<?= $online === null ? ' hidden' : '' ?>>閲覧者　<span id="id-onlinecount"><?= h($online) ?></span>人</p>
        <?php endif; ?>
        <div id="id-room-live" data-watch="guest" data-url="../api/chat_log_list.php?room_id=<?= h($context->id) ?>"
             data-token="<?= h(Csrf::token(RoomEntry::token($context, 'watch', 0))) ?>">
          <?php require __DIR__ . '/parts/members.tpl.php'; ?>
        </div>
        <nav class="room-links">
          <a class="room-button" href="<?= h($context->url('room_enter')) ?>">入室する</a>
          <a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>">ルーム一覧へ</a>
          <?php if ($settings['allow_free_settings']): ?>
            <a href="<?= h($context->url('room_setting')) ?>">ルーム設定変更</a>
          <?php endif; ?>
          <?php if ($isAdmin): ?><a href="<?= h($context->url('admin')) ?>">管理画面へ</a><?php endif; ?>
        </nav>
      </div>
    </div>
    <div class="watch-logs">
      <p>ログ表示　100行　ログ更新　60秒</p>
      <?php require __DIR__ . '/parts/chat_log.tpl.php'; ?>
    </div>
  </main>
  <script src="<?= h(assetUrl('../js/chat_log.js')) ?>"></script>
  <script src="<?= h(assetUrl('../js/heartbeat.js')) ?>"></script>
</body>
</html>
