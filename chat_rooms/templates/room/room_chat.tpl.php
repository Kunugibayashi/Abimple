<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var array $entry */
/** @var int $characterId */
/** @var int $visitId */
/** @var array[] $extensions */
/** @var bool $canView */
/** @var int|null $online */
/** @var array<int, array{character_id: int, full_name: string}> $recipients */
/** @var array<int, array{full_name: string, character_id?: int, color?: string, background_color?: string}> $participants */
/** @var array[] $logs */
/** @var array<string, string>|null $extensionStyles */
/** @var string $query */
/** @var array{minutes: int, elapsed: int}|null $replyWarning */
?>
<!doctype html>
<html lang="ja">
<?php require $context->part('header'); ?>
<body class="room">
  <main class="room-top chat-layout">
    <div class="chat-controls" id="id-chat-controls">
      <header class="chat-title">
        <?php require $context->part('chat_links'); ?>
        <?php require $context->part('exit_form'); ?>
      </header>
      <div class="chat-input">
        <?php require $context->part('chat_form'); ?>
        <?php foreach ($extensions as $item): if (!isset($item['panel'])) continue; ?>
          <section class="extension-panel" aria-label="<?= h($item['name']) ?>"><?= $item['html'] ?></section>
        <?php endforeach; ?>
      </div>
    </div>
    <div id="id-chat-divider" class="chat-divider" role="separator" tabindex="0"
         aria-orientation="horizontal" aria-controls="id-chat-controls" aria-label="発言欄の高さ"
         title="上下にドラッグ、または上下キーで高さを変更"></div>
    <div class="chat-output">
      <h1 class="log-heading" id="id-room-log-heading"><?php require $context->part('guide'); ?></h1>
      <div id="id-room-live">
        <?php require $context->part('live'); ?>
      </div>
    </div>
  </main>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/chat_log.js'))) ?>"></script>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/heartbeat.js'))) ?>"></script>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/chat.js'))) ?>"></script>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/chat_divider.js'))) ?>"></script>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/game.js'))) ?>"></script>
  <?php require $context->part('extension_scripts'); ?>
</body>
</html>
