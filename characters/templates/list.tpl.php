<section class="panel">
  <h1><?= h($title) ?></h1>
  <?php if ($admin): ?>
    <p class="note">管理ユーザーはすべての名簿を編集・削除できます。非表示に設定した項目も表示されます。
      <?php if (!$personal): ?>操作・ユーザーID・ユーザー名は管理ユーザーのみ表示されます。<?php endif; ?>
    </p>
  <?php endif; ?>
  <?php if (!$personal): ?>
    <?php Template::render('characters/templates/parts/search', compact('searchFields', 'criteria')); ?>
  <?php endif; ?>
  <?php if ($user): ?>
    <div class="actions">
      <a href="signup.php">名簿登録</a>
      <a href="<?= $personal ? 'list' : 'my_list' ?>.php"><?= $personal ? '名簿一覧' : '自分の名簿一覧' ?></a>
      <?php if (!$personal && $characters): ?><a href="export.php">名簿の一括出力</a><?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if (!$characters): ?>
    <p>該当する名簿はありません。</p>
  <?php endif; ?>
  <?php if (!$personal && $pageCount > 1) Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
  <ul class="roster">
    <?php foreach ($characters as $entry): ?>
      <?php Template::render('characters/templates/parts/list_item', compact(
        'entry', 'fields', 'ownerNames', 'personal', 'admin', 'user'
      )); ?>
    <?php endforeach; ?>
  </ul>
  <?php if (!$personal) Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
</section>
