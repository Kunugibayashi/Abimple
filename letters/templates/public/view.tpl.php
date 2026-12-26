<?php
/** @var array[] $letters */
/** @var bool $isAdmin */
?>
<section class="panel letters">
  <h1>公開私書詳細</h1>
  <?php if ($isAdmin): ?>
    <p>管理ユーザーでログインしています。<br>
      管理ユーザーは<strong class="point">すべての私書の「削除」が可能</strong>です。</p>
  <?php endif; ?>
  <?php if (!$letters): ?><p>データがありません。</p><?php endif; ?>
  <?php foreach ($letters as $letter): ?>
    <?php Template::render('letters/templates/parts/message', compact('letter')); ?>
    <?php if ($isAdmin): ?>
      <div class="actions">
        <a class="button warning" href="inbox_delete.php?id=<?= h($letter['id']) ?>&amp;from=public_list">削除</a>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
  <div class="page-back-wrap"><a class="button" href="<?= h(ListNavigation::getUrl('letters')) ?>">一覧に戻る</a></div>
</section>
