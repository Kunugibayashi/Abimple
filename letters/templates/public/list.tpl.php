<?php
/** @var bool $isAdmin */
/** @var array[] $letters */
/** @var int $page */
/** @var int $pageCount */
/** @var int $total */
?>
<section class="panel letters">
  <h1>公開私書一覧</h1>
  <?php if ($isAdmin): ?>
    <p>管理ユーザーでログインしています。<br>
      管理ユーザーは<strong class="point">すべての私書の「削除」が可能</strong>です。<br>
      私書を削除する場合は、詳細画面から「削除」を選択してください。</p>
  <?php endif; ?>
  <p>公開私書箱は受信箱のみを表示しています。</p>
  <?php if ($pageCount > 1) Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
  <?php Template::render('letters/templates/parts/list', ['letters' => $letters, 'box' => 'public']); ?>
  <?php Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
</section>
