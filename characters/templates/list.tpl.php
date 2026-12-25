<?php
/** @var string $title */
/** @var bool $admin */
/** @var bool $personal */
/** @var array|null $user */
/** @var array[] $characters */
/** @var array<string, array{string, int, bool}> $fields */
/** @var array<string, string> $criteria */
/** @var array<string, array> $searchFields */
/** @var array<int, string> $ownerNames */
/** @var int $page */
/** @var int $pageCount */
/** @var int $total */
?>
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
  <?php if ($characters): ?>
    <?php
    $canEdit = $personal || $admin;
    $showOwner = $admin && !$personal;
    $showLetter = !$personal && $user && Letter::isEnabled();
    $columns = array_filter($fields, static fn($field) => $field[1] !== 10000);
    ?>
    <div class="table-wrap">
      <table class="record-list roster<?= $personal ? ' personal-roster' : '' ?>">
        <thead><tr>
          <?php if ($canEdit): ?><th scope="col">操作</th><?php endif; ?>
          <?php if ($showLetter): ?><th scope="col">私書</th><?php endif; ?>
          <?php if ($showOwner): ?><th scope="col"><?= h(CHARACTER_ID_LABEL) ?></th><?php endif; ?>
          <?php foreach ($columns as [$label]): ?><th scope="col"><?= h($label) ?></th><?php endforeach; ?>
          <?php if ($showOwner): ?><th scope="col">ユーザーID</th><th scope="col">ユーザー名</th><?php endif; ?>
          <th scope="col">登録日</th><th scope="col">更新日</th>
        </tr></thead>
        <tbody>
          <?php foreach ($characters as $entry): ?>
            <?php Template::render('characters/templates/parts/list_item', compact(
              'entry', 'columns', 'ownerNames', 'canEdit', 'showOwner', 'showLetter'
            )); ?>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
  <?php if (!$personal) Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
</section>
