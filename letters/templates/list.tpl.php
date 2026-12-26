<?php
/** @var bool $isAdmin */
/** @var string $heading */
/** @var bool $isInbox */
/** @var array[] $letters */
/** @var string $box */
?>
<section class="panel letters mailbox">
  <h1><?= h($heading) ?></h1>
  <?php if ($isAdmin): ?>
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong></p>
  <?php endif; ?>
  <?php Template::render('letters/templates/parts/notice'); ?>
  <?php if ($letters): ?>
    <div class="export-wrap"><a class="button download-button" href="<?= h($box) ?>_export.php">一括DL</a></div>
  <?php endif; ?>
  <?php Template::render('letters/templates/parts/list', compact('letters', 'box')); ?>
</section>
