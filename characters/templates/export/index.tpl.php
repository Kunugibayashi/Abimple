<?php
/** @var array<string, array{string, int, bool}> $columns */
/** @var array<int, array> $rows */
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h(SITE_TITLE) ?> 名簿一覧</title>
  <?php Template::render('templates/parts/export_styles'); ?>
</head>
<body>
  <main class="page">
    <h1><?= h(SITE_TITLE) ?> 名簿一覧</h1>
    <div class="table-wrap">
      <table class="roster roster-index">
        <thead>
          <tr>
            <?php foreach ($columns as $key => [$label]): ?><th scope="col" class="cell-<?= h(str_replace('_', '-', $key)) ?>"><?= h($label) ?></th><?php endforeach; ?>
            <th scope="col" class="cell-date">作成日</th><th scope="col" class="cell-date">更新日</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $id => $row): ?>
            <tr>
              <?php foreach ($columns as $key => $field): ?>
                <td>
                  <?php if ($key === 'full_name'): ?>
                    <a href="<?= h($id) ?>.html"><?= h($row[$key]) ?></a>
                  <?php else: ?>
                    <?php Template::render('characters/templates/parts/value', ['key' => $key, 'value' => $row[$key]]); ?>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
              <td><?php Template::render('templates/parts/date', ['date' => $row['created_at']]); ?></td>
              <td><?php Template::render('templates/parts/date', ['date' => $row['updated_at']]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
