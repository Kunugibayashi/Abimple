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
  <main class="room-top">
    <h1><?= h($extensions[0]['name']) ?></h1>
    <p><a href="<?= h($context->visitUrl('room_chat', $entry)) ?>">通常チャットに戻る</a></p>
    <?php require $context->part('chat_links'); ?>
    <?php require $context->part('chat_form'); ?>
    <?php require $context->part('exit_form'); ?>
    <section class="extension-panel"><?= $extensions[0]['html'] ?></section>
    <div class="chat-output">
      <h2 class="log-heading" id="id-room-log-heading"><?php require $context->part('guide'); ?></h2>
      <div id="id-room-live">
        <?php require $context->part('live'); ?>
      </div>
    </div>
  </main>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/chat_log.js'))) ?>"></script>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/heartbeat.js'))) ?>"></script>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/chat.js'))) ?>"></script>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/game.js'))) ?>"></script>
  <?php require $context->part('extension_scripts'); ?>
</body>
</html>
