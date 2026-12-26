<?php
/** @var array $log */
?>
<article class="chat-record<?= $log['recipient_id'] ? ' whisper' : '' ?>"
         <?php if ($log['kind'] === 'message'): ?>
    style="color:<?= h($log['color']) ?>;background-color:var(--message-background, <?= h($log['background_color']) ?>)"
  <?php endif; ?>
  data-log-id="<?= h($log['id']) ?>" data-revision="<?= h($log['revision']) ?>">
  <?php if ($log['kind'] === 'message'): ?>
    <?php if (!$log['recipient_id'] && $log['memo'] !== ''): ?>
      <span class="speaker" tabindex="0"><strong><?= h($log['full_name']) ?></strong>
        <small class="chat-memo" role="tooltip">備考：<?= h($log['memo']) ?></small>
      </span>
    <?php elseif ($log['recipient_id']): ?>
      <strong class="whisper-to">（<?= h($log['full_name']) ?>→<?= h($log['recipient_name']) ?>）</strong>
    <?php else: ?>
      <strong><?= h($log['full_name']) ?></strong>
    <?php endif; ?>
    <span class="chat-arrow">≫</span>
    <div class="message-body"><?= ChatMessage::render($log) ?></div>
    <?php if ($log['revision'] > 1): ?><small class="chat-edited">（編集済み）</small><?php endif; ?>
  <?php else: ?>
    <?php if ($log['recipient_id']): ?>
      <strong class="system-name whisper-to">（<?= h(CHAT_LOG_SYSTEM_NAME) ?>→<?= h($log['recipient_name']) ?>）</strong>
    <?php else: ?>
      <strong class="system-name"><?= h($log['full_name'] !== '' ? $log['full_name'] : CHAT_LOG_SYSTEM_NAME) ?></strong>
    <?php endif; ?>
    <span class="chat-arrow">≫</span>
    <div class="system-message"><?= ChatMessage::render($log) ?></div>
  <?php endif; ?>
  <?php Template::render('templates/parts/date', ['date' => $log['created_at']]); ?>
</article>
