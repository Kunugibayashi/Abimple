<?php
/** @var array $record */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
?>
<section class="panel">
  <h1>入退室履歴の削除確認</h1>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($success === '' && !$errors): ?>
    <p>この履歴を削除しますか？</p>
    <p><?php Template::render('templates/parts/date', ['date' => $record['created_at']]); ?>
      <strong><?= h($record['room_title']) ?></strong>　<?= h($record['message']) ?></p>
    <form method="post" class="actions">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <button type="submit">削除する</button>
      <a href="entry_exit_history_list.php">取り消す</a>
    </form>
  <?php else: ?>
    <a href="entry_exit_history_list.php">履歴に戻る</a>
  <?php endif; ?>
</section>
