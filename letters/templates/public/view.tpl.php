<?php
/** @var array[] $letters */
/** @var bool $isAdmin */
?>
<section class="panel letters">
  <h1>公開私書詳細</h1>
  <?php if ($isAdmin): ?>
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
      管理ユーザーは<strong class="point">すべての私書の「削除」が可能</strong>です。</p>
  <?php endif; ?>
  <?php if (!$letters): ?><p>データがありません。</p><?php endif; ?>
  <?php foreach ($letters as $letter): ?>
    <?php
    $deleteUrl = $isAdmin ? 'inbox_delete.php?id=' . (int) $letter['id'] . '&from=public_list' : null;
    Template::render('letters/templates/parts/message', compact('letter', 'deleteUrl'));
    ?>
  <?php endforeach; ?>
  <div class="page-back-wrap"><a class="button" href="<?= h(ListNavigation::getUrl('letters')) ?>">一覧に戻る</a></div>
</section>
