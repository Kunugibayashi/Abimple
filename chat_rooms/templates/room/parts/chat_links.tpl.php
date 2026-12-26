<?php
/** @var RoomContext $context */
/** @var array $entry */
/** @var string $query */
/** @var int|null $online */
/** @var bool $canView */
?>
<div class="chat-tools">
  <?php if (CHAT_ROOM_SHOW_ONLINE === 1): ?>
    <span id="id-viewers"<?= $online === null ? ' hidden' : '' ?>>閲覧者：<span id="id-onlinecount"><?= h($online) ?></span>人</span>
  <?php endif; ?>
  <?php if ($canView): ?><a href="<?= h($context->url('download_current_log', 'download') . $query) ?>">現行ログDL</a><?php endif; ?>
  <a href="<?= h($context->visitUrl('edit_list', $entry)) ?>" target="_blank" rel="noopener">発言編集</a>
</div>
