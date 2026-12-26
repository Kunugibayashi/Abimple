<?php
/** @var array $post */
/** @var bool $isAdmin */
?>
<article class="panel information">
  <h1>お知らせ</h1>
  <?php if ($isAdmin): ?><p class="admin-notice"><strong>管理ユーザーでログインしています。</strong></p><?php endif; ?>
  <div class="information-view">
    <h2><?= h($post['title']) ?></h2>
    <div class="information-date"><?php Template::render('information/templates/parts/date', compact('post')); ?></div>
    <div class="information-message"><?= InformationMessage::format($post['message']) ?></div>
  </div>
  <?php if ($isAdmin): ?>
    <div class="actions">
      <?php Template::render('information/templates/parts/actions', compact('post')); ?>
    </div>
  <?php endif; ?>
  <div class="page-back-wrap">
    <a class="button" href="list.php">一覧に戻る</a>
  </div>
</article>
