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
  <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong></p>
  <?php Template::render('templates/parts/messages', compact('errors', 'success') + [
    'detailUrl' => $success !== '' && $action !== 'delete' ? 'view.php?id=' . $post['id'] : null,
  ]); ?>
  <?php if ($success === ''): ?>
    <form method="post"<?= $action === 'delete' ? ' class="confirmation"' : '' ?>>
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <?php if ($action === 'delete'): ?>
        <p><strong class="point"><?= h($post['id']) ?>：<?= h($post['title']) ?></strong> を削除します。</p>
        <p>よろしいですか？</p>
        <button class="delete" type="submit">はい</button>
      <?php else: ?>
        <?php Template::render('information/templates/parts/fields', compact('post')); ?>
        <button type="submit"><?= $action === 'signup' ? '登録' : '更新' ?></button>
      <?php endif; ?>
    </form>
  <?php endif; ?>
  <div class="page-back-wrap">
    <a class="button" href="list.php">一覧に戻る</a>
  </div>
</section>
