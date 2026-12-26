<?php
/** @var bool $isAdmin */
/** @var RoomContext $context */
/** @var array $settings */
/** @var array $entry */
/** @var int $characterId */
/** @var int $visitId */
/** @var array[] $logs */
?>
<!doctype html>
<html lang="ja">
<?php require $context->part('header'); ?>
<body class="room">
  <main class="room-top">
    <header class="room-title">
      <span><?= h($settings['title']) ?>　<?= h($entry['full_name']) ?></span>
      <h1>発言編集</h1>
    </header>
    <p>発言を編集し、同じ行の「更新」ボタンを押してください。編集できるのは発言本文だけです。出力されたログは編集できません。</p>
    <?php if ($isAdmin): ?>
      <p>管理ユーザーでログインしています。他のユーザーの通常発言も編集できます。ささやきは自分が送信したものだけを編集できます。</p>
    <?php else: ?>
      <p>自分の発言と、自分が送信したささやきのみ編集できます。</p>
    <?php endif; ?>
    <?php if (!$logs): ?>
      <p>編集できる発言はありません。</p>
    <?php else: ?>
      <div class="edit-list">
        <table>
          <thead><tr><th>操作</th><th>ID</th><th>名前</th><th>発言</th>
            <?php if ($isAdmin): ?><th>ユーザーID</th><th>ユーザー名</th><?php endif; ?>
          </tr></thead>
          <tbody>
          <?php foreach ($logs as $log): ?>
            <tr>
              <td>
                <form id="id-edit-<?= h($log['id']) ?>" class="edit-message" method="post"
                      action="<?= h($context->url('edit', 'api') . $context->visitQuery($entry)) ?>">
                  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'edit_' . $log['id'], $visitId))) ?>">
                  <input type="hidden" name="id" value="<?= h($log['id']) ?>">
                  <button type="submit">更新</button>
                  <span role="status"></span>
                </form>
              </td>
              <td><?= h($log['id']) ?></td>
              <td><?= h($log['full_name']) ?><?php if ($log['recipient_id']): ?> → <?= h($log['recipient_name']) ?><?php endif; ?>
                <br><small><?php Template::render('templates/parts/date', ['date' => $log['created_at']]); ?></small>
              </td>
              <td><textarea form="id-edit-<?= h($log['id']) ?>" aria-label="発言 <?= h($log['id']) ?>" name="message" rows="3" maxlength="3000"><?= h($log['message']) ?></textarea></td>
              <?php if ($isAdmin): ?><td><?= h($log['user_id'] ?? '') ?></td><td><?= h($log['user_name'] ?? '') ?></td><?php endif; ?>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>
  <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/edit.js'))) ?>"></script>
</body>
</html>
