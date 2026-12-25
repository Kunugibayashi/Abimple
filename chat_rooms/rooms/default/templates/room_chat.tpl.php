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
?>
<!doctype html>
<html lang="ja">
<?php require __DIR__ . '/parts/header.tpl.php'; ?>
<body class="room">
  <main class="room-top chat-layout">
    <div class="chat-controls" id="id-chat-controls">
      <header class="room-title chat-title">
        <span><?= h($entry['full_name']) ?> で入室中</span>
        <h1><?php require __DIR__ . '/parts/guide.tpl.php'; ?></h1>
        <?php require __DIR__ . '/parts/exit_form.tpl.php'; ?>
      </header>
      <div class="chat-input">
        <?php require __DIR__ . '/parts/chat_form.tpl.php'; ?>
        <?php foreach ($extensions as $item): if (!isset($item['panel'])) continue; ?>
          <section class="extension-panel" aria-label="<?= h($item['name']) ?>"><?= $item['html'] ?></section>
        <?php endforeach; ?>
      </div>
      <section class="game-actions" aria-label="ダイスと抽選">
        <?php require __DIR__ . '/parts/dice.tpl.php'; ?>
        <?php require __DIR__ . '/parts/omikuji.tpl.php'; ?>
        <?php require __DIR__ . '/parts/deck.tpl.php'; ?>
        <?php foreach (Room::GAMES as $key => $label): ?>
          <?php if ($settings[$key . '_enabled'] && $settings[$key . '_type'] === 1): ?>
            <small>枠ありボタンはささやきで表示されます</small>
            <?php break; ?>
          <?php endif; ?>
        <?php endforeach; ?>
      </section>
    </div>
    <div id="id-chat-divider" class="chat-divider" role="separator" tabindex="0"
         aria-orientation="horizontal" aria-controls="id-chat-controls" aria-label="発言欄の高さ"
         title="上下にドラッグ、または上下キーで高さを変更"></div>
    <div id="id-room-live">
      <?php require __DIR__ . '/parts/live.tpl.php'; ?>
    </div>
  </main>
  <script src="<?= h(assetUrl('../js/chat_log.js')) ?>"></script>
  <script src="<?= h(assetUrl('../js/heartbeat.js')) ?>"></script>
  <script src="<?= h(assetUrl('../js/chat.js')) ?>"></script>
  <script src="<?= h(assetUrl('../js/chat_divider.js')) ?>"></script>
  <script src="<?= h(assetUrl('../js/game.js')) ?>"></script>
  <?php require __DIR__ . '/parts/extension_scripts.tpl.php'; ?>
</body>
</html>
