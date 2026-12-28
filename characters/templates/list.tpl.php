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
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><?php if (!$personal): ?><br>
      「操作」「ユーザーID」「ユーザー名」のカラムは管理ユーザーのみ表示されます。<br>
      管理ユーザーは<strong class="point">すべての名簿の「編集」「削除」が可能</strong>です。<br>
      管理ユーザーは非表示にしているすべてのカラムが表示されます。
    <?php endif; ?></p>
  <?php endif; ?>
  <?php if (!$personal): ?>
    <?php Template::render('characters/templates/parts/search', compact('searchFields', 'criteria')); ?>
  <?php endif; ?>
  <?php if ($user && !$personal && $characters): ?>
    <div class="export-wrap"><a class="button download-button" href="export.php">一括DL</a></div>
  <?php endif; ?>
  <?php if (!$characters): ?>
    <p>データがありません。</p>
  <?php endif; ?>
  <?php if (!$personal) Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
  <?php if ($characters): ?>
    <?php
    $canEdit = $personal || $admin;
    $showOwner = $admin && !$personal;
    $showLetter = !$personal && $user && Letter::isEnabled();
    $columns = array_filter($fields, static fn(string $key) => !Character::isLongText($key), ARRAY_FILTER_USE_KEY);
    ?>
    <div class="table-wrap">
      <table class="record-list roster<?= $personal ? ' personal-roster' : '' ?>">
        <thead><tr>
          <?php if ($canEdit): ?><th scope="col" class="cell-action">操作</th><?php endif; ?>
          <?php if ($showLetter): ?><th scope="col" class="cell-letter">私書</th><?php endif; ?>
          <?php if ($showOwner): ?><th scope="col" class="cell-id"><?= h(CHARACTER_ID_LABEL) ?></th><?php endif; ?>
          <?php foreach ($columns as $key => [$label]): ?><th scope="col" class="cell-<?= h(str_replace('_', '-', $key)) ?>"><?= h($label) ?></th><?php endforeach; ?>
          <?php if ($showOwner): ?><th scope="col">ユーザーID</th><th scope="col">ユーザー名</th><?php endif; ?>
          <th scope="col" class="cell-date">作成日</th><th scope="col" class="cell-date">更新日</th>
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
  <?php if (!$personal) Template::render('templates/parts/pagination', compact('page', 'pageCount')); ?>
</section>
