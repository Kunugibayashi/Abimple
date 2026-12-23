<section class="panel">
  <h1>チャットルーム入退室履歴</h1>
  <p>最新100件を表示しています。</p>
  <?php if (!$records): ?><p>データがありません。</p><?php endif; ?>
  <ol class="history-list">
    <?php foreach ($records as $record): ?>
      <li>
        <?php Template::render('templates/parts/date', ['date' => $record['created_at']]); ?>
        <strong><?= h($record['room_title']) ?></strong>
        <?php if (preg_match('/^(.+)(が(?:入室|退室)しました。)$/usD', $record['message'], $parts)): ?>
          <span><strong><?= h($parts[1]) ?></strong><?= h($parts[2]) ?></span>
        <?php else: ?>
          <span><?= h($record['message']) ?></span>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
          <a href="delete_entry_exit_history.php?id=<?= h($record['id']) ?>">削除</a>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</section>
