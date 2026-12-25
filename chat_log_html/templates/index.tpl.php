<?php
/** @var array[] $records */
/** @var array<int, string> $names */
?>
<!doctype html>
<html lang="ja">
<head><meta charset="utf-8"><title><?= h(SITE_TITLE) ?>　ログ倉庫</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { color: #000; background: #fff; margin: 0; font: 1rem/1.6 sans-serif; }
    h1 { margin: 0; padding: .6rem; background: #696969; color: #fff; font-size: 1.1rem; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #c0c0c0; }
    th, td { text-align: left; padding: .5rem; overflow-wrap: anywhere; }
    tbody tr:nth-child(odd) { background: #f5f5f5; }
    .participant { display: inline-block; padding-inline: .25rem; }
  </style>
</head>
<body>
  <h1><?= h(SITE_TITLE) ?>　ログ倉庫</h1>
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
