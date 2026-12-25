<?php
/** @var array[] $letters */
/** @var bool $isAdmin */
?>
<section class="panel letters">
  <h1>公開私書詳細</h1>
  <?php if (!$letters): ?><p>データがありません。</p><?php endif; ?>
  <?php foreach ($letters as $letter): ?>
    <?php Template::render('letters/templates/parts/message', compact('letter')); ?>
    <?php if ($isAdmin): ?>
      <a href="inbox_delete.php?id=<?= h($letter['id']) ?>&amp;from=public_list">削除</a>
    <?php endif; ?>
  <?php endforeach; ?>
  <div class="actions"><a href="<?= h(ListNavigation::getUrl('letters')) ?>">公開私書一覧に戻る</a></div>
</section>
