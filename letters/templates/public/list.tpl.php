<?php
/** @var array[] $letters */
/** @var int $page */
/** @var int $pageCount */
/** @var int $total */
?>
<section class="panel letters">
  <h1>公開私書一覧</h1>
  <p>宛先ごとに最新の1通を表示しています。タイトルを選ぶと、その宛先の受信履歴を読めます。</p>
  <?php if ($pageCount > 1) Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
  <?php Template::render('letters/templates/parts/list', ['letters' => $letters, 'box' => 'public']); ?>
  <?php Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
</section>
