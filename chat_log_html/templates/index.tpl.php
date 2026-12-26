<?php
/** @var array[] $records */
/** @var array<int, string> $names */
?>
<!doctype html>
<html lang="ja">
<head><meta charset="utf-8"><title><?= h(SITE_TITLE) ?>　ログ一覧</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { color: #000; background: #fff; margin: 0; padding: 2rem; font: 1rem/1.6 sans-serif; }
    h1 { margin: 0; padding: .6rem; background: #696969; color: #fff; font-size: 1.1rem; }
    table { table-layout: fixed; margin: 1rem 0; width: 100%; border-collapse: collapse; }
    th { background: #c0c0c0; }
    th, td { text-align: left; padding: .5rem; overflow-wrap: anywhere; }
    th:first-child { width: 12rem; }
    th:nth-child(2) { width: 20rem; }
    td { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    @media (max-width: 46rem) {
      body { padding: .5rem; }
      table { table-layout: auto; }
      td { white-space: normal; }
    }
    tbody tr:nth-child(even) { background: #f5f5f5; }
    .archive-names { display: flex; flex-wrap: wrap; gap: .5rem; white-space: normal; }
    .participant { max-width: 100%; box-sizing: border-box; padding: .2rem; border-radius: .2rem; }
  </style>
</head>
<body>
  <h1><?= h(SITE_TITLE) ?>　ログ一覧</h1>
  <table>
    <thead><tr><th>作成日</th><th>ルーム</th><th>参加者</th></tr></thead>
    <tbody>
    <?php foreach ($records as $record): ?>
      <tr>
        <td><?php Template::render('templates/parts/date', ['date' => $record['created_at']]); ?></td>
        <td><?php if (isset($names[$record['id']])): ?>
          <a href="<?= h(rawurlencode($names[$record['id']])) ?>"><?= h($record['room_title']) ?></a>
        <?php else: ?><?= h($record['room_title']) ?><?php endif; ?></td>
        <td><?php Template::render('chat_log_html/templates/participants', ['stored' => $record['participants']]); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
