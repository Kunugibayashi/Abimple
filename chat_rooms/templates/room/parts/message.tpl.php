<?php
/** @var array $log */
?>
<article class="chat-record<?= $log['recipient_id'] ? ' whisper' : '' ?>"
         <?php if ($log['kind'] === 'message'): ?>
    style="color:<?= h($log['color']) ?>;background-color:var(--message-background, <?= h($log['background_color']) ?>)"
  <?php endif; ?>
  data-log-id="<?= h($log['id']) ?>" data-revision="<?= h($log['revision']) ?>">
  <?php Template::render('templates/parts/date', ['date' => $log['created_at']]); ?>
  <?php if ($log['kind'] === 'message'): ?>
    <?php if (!$log['recipient_id'] && $log['memo'] !== ''): ?>
      <span class="speaker" tabindex="0"><strong><?= h($log['full_name']) ?></strong>
        <small class="chat-memo" role="tooltip">備考：<?= h($log['memo']) ?></small>
      </span>
    <?php else: ?>
      <strong><?= h($log['full_name']) ?></strong>
    <?php endif; ?>
    <?php if ($log['recipient_id']): ?>
      <span class="whisper-to">→ <?= h($log['recipient_name']) ?> にささやき</span>
    <?php endif; ?>
    <?php if ($log['revision'] > 1): ?><small>（編集済み）</small><?php endif; ?>
    <div class="message-body"><?= ChatMessage::render($log) ?></div>
  <?php else: ?>
    <?php if ($log['recipient_id']): ?>
      <strong class="system-name whisper-to">（<?= h(CHAT_LOG_SYSTEM_NAME) ?>→<?= h($log['recipient_name']) ?>）</strong>
    <?php else: ?>
      <strong class="system-name"><?= h($log['full_name'] !== '' ? $log['full_name'] : CHAT_LOG_SYSTEM_NAME) ?></strong>
    <?php endif; ?>
    <div class="system-message"><?= ChatMessage::render($log) ?></div>
  <?php endif; ?>
</article>
