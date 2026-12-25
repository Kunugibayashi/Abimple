<?php
/** @var array $post */
/** @var bool $isAdmin */
?>
<article class="panel information">
  <h1><?= h($post['title']) ?></h1>
  <p class="note">作成日　<?php Template::render('information/templates/parts/date', compact('post')); ?></p>
  <div class="information-message"><?= InformationMessage::format($post['message']) ?></div>
  <div class="actions">
    <a href="list.php">一覧に戻る</a>
    <?php if ($isAdmin): ?>
      <?php Template::render('information/templates/parts/actions', compact('post')); ?>
    <?php endif; ?>
  </div>
</article>
