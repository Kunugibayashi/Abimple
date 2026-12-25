<?php
/** @var string $heading */
/** @var bool $isInbox */
/** @var array[] $letters */
/** @var string $box */
?>
<section class="panel letters">
  <h1><?= h($heading) ?></h1>
  <?php Template::render('letters/templates/parts/notice'); ?>
  <nav class="actions">
    <a href="<?= $isInbox ? 'outbox' : 'inbox' ?>_my_list.php"><?= $isInbox ? '送信箱' : '受信箱' ?></a>
    <a href="<?= h(siteUrl('characters/src/list.php')) ?>">名簿から送信</a>
    <?php if ($letters): ?><a href="<?= h($box) ?>_export.php"><?= h($heading) ?>の一括出力</a><?php endif; ?>
  </nav>
  <?php Template::render('letters/templates/parts/list', compact('letters', 'box')); ?>
</section>
