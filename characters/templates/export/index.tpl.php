<?php
/** @var array<string, array{string, int, bool}> $columns */
/** @var array<int, array> $rows */
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h(SITE_TITLE) ?> 名簿</title>
  <?php Template::render('templates/parts/export_styles', ['feature' => 'characters']); ?>
</head>
<body>
  <main class="page">
    <h1><?= h(SITE_TITLE) ?> 名簿</h1>
    <table class="roster-index">
      <thead>
        <tr>
          <?php foreach ($columns as [$label]): ?><th scope="col"><?= h($label) ?></th><?php endforeach; ?>
          <th scope="col">作成日</th><th scope="col">更新日</th>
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
  </main>
</body>
</html>
