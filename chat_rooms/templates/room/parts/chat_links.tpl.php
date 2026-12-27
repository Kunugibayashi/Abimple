<?php
/** @var RoomContext $context */
/** @var array $entry */
/** @var string $query */
/** @var int|null $online */
/** @var bool $canView */
/** @var string|null $screenId */
?>
<div class="chat-tools">
  <?php if (CHAT_ROOM_SHOW_ONLINE === 1): ?>
    <span id="id-viewers"<?= $online === null ? ' hidden' : '' ?>>閲覧者：<span id="id-onlinecount"><?= h($online) ?></span>人</span>
  <?php endif; ?>
  <?php if ($canView): ?><a href="<?= h($context->url('download_current_log', 'download') . $query) ?>">現行ログDL</a><?php endif; ?>
  <a href="<?= h($context->visitUrl('edit_list', $entry)) ?>" target="_blank" rel="noopener">発言編集</a>
  <details class="chat-menu" name="chat-menu">
    <summary>チャット設定</summary>
    <div class="chat-menu-body chat-settings">
      <?php require $context->part('chat_settings'); ?>
    </div>
  </details>
  <?php if ($screenId === null): ?>
    <details class="chat-menu" name="chat-menu">
      <summary>ダイス等</summary>
      <section class="chat-menu-body game-actions" aria-label="ダイスと抽選">
        <?php require $context->part('dice'); ?>
        <?php require $context->part('omikuji'); ?>
        <?php require $context->part('deck'); ?>
        <p class="menu-result" role="alert"></p>
      </section>
    </details>
  <?php endif; ?>
</div>
