<?php
/** @var RoomContext $context */
/** @var bool $canView */
/** @var array<int, array{full_name: string, character_id?: int, color?: string, background_color?: string}> $participants */
/** @var array[] $logs */
if ($canView): ?>
  <?php require __DIR__ . '/members.tpl.php'; ?>
  <?php require __DIR__ . '/chat_log.tpl.php'; ?>
<?php else: ?>
  <p>閲覧には<a href="<?= h($context->url('secret_top')) ?>" target="_blank" rel="noopener">キーワードの確認</a>が必要です。</p>
<?php endif; ?>
