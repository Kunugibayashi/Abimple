<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var array $entry */
/** @var int $characterId */
/** @var int $visitId */
/** @var array[] $logs */
?>
<!doctype html>
<html lang="ja">
<?php require __DIR__ . '/parts/header.tpl.php'; ?>
<body class="room">
  <main class="room-top">
    <header class="room-title">
      <span><?= h($settings['title']) ?>　<?= h($entry['full_name']) ?></span>
      <h1>発言編集</h1>
    </header>
    <p>編集できるのは発言本文だけです。ささやきは自分が送信したものだけを編集できます。出力されたログは編集できません。</p>
    <?php if (!$logs): ?><p>編集できる発言はありません。</p><?php endif; ?>
    <?php foreach ($logs as $log): ?>
      <form class="edit-message" method="post"
            action="../api/edit.php?room_id=<?= h($context->id) ?>&amp;character_id=<?= h($characterId) ?>&amp;visit_id=<?= h($visitId) ?>">
        <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'edit_' . $log['id'], $visitId))) ?>">
        <input type="hidden" name="id" value="<?= h($log['id']) ?>">
        <label>
          <?php Template::render('templates/parts/date', ['date' => $log['created_at']]); ?>
          <span class="message-id">ID <?= h($log['id']) ?></span>
          <strong><?= h($log['full_name']) ?></strong>
          <?php if (isset($log['user_id'])): ?>
            <small class="message-account">ユーザーID <?= h($log['user_id']) ?>　ユーザー名 <?= h($log['user_name']) ?></small>
          <?php endif; ?>
          <?php if ($log['recipient_id']): ?> → <?= h($log['recipient_name']) ?> にささやき<?php endif; ?>
          <textarea name="message" rows="3" maxlength="3000"><?= h($log['message']) ?></textarea>
        </label>
        <button type="submit">本文を保存</button>
        <span role="status"></span>
      </form>
    <?php endforeach; ?>
  </main>
  <script src="<?= h(assetUrl('../js/edit.js')) ?>"></script>
</body>
</html>
