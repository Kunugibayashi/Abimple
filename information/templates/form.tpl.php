<?php
/** @var string $heading */
/** @var string $action */
/** @var array $post */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
?>
<section class="panel information">
  <h1><?= h($heading) ?></h1>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($success === ''): ?>
    <form method="post">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <?php if ($action === 'delete'): ?>
        <p><?= h($post['id']) ?>：「<?= h($post['title']) ?>」を削除します。よろしいですか？</p>
        <button class="delete" type="submit">はい</button>
      <?php else: ?>
        <?php Template::render('information/templates/parts/fields', compact('post')); ?>
        <button type="submit"><?= $action === 'signup' ? '登録' : '更新' ?></button>
      <?php endif; ?>
    </form>
  <?php endif; ?>
  <div class="actions">
    <?php if ($success !== '' && $action !== 'delete'): ?>
      <a href="view.php?id=<?= h($post['id']) ?>">投稿を確認</a>
    <?php endif; ?>
    <a href="list.php">一覧に戻る</a>
  </div>
</section>
