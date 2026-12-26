<?php
/** @var array $record */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
$showForm = $success === '' && !$errors;
?>
<section class="panel">
  <h1>チャットルーム入退室履歴削除</h1>
  <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong></p>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($showForm): ?>
    <p><strong class="point"><?= h($record['room_title']) ?>：<?= h($record['message']) ?></strong> を削除します。</p>
    <form method="post" class="confirmation">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <button type="submit" class="warning">はい</button>
    </form>
  <?php endif; ?>
  <div class="page-back-wrap">
    <a class="button" href="entry_exit_history_list.php">一覧に戻る</a>
  </div>
</section>
