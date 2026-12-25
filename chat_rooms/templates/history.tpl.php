<?php
/** @var array[] $records */
/** @var bool $isAdmin */
?>
<section class="panel">
  <h1>チャットルーム入退室履歴</h1>
  <p>最新100件を表示しています。</p>
  <?php if (!$records): ?><p>データがありません。</p>
  <?php else: ?>
    <table class="record-list history-list">
      <thead><tr>
        <th scope="col">日時</th><th scope="col">ルーム</th><th scope="col">内容</th>
        <?php if ($isAdmin): ?><th scope="col">操作</th><?php endif; ?>
      </tr></thead>
      <tbody>
        <?php foreach ($records as $record): ?>
          <tr>
            <td data-label="日時"><?php Template::render('templates/parts/date', ['date' => $record['created_at']]); ?></td>
            <td data-label="ルーム"><strong><?= h($record['room_title']) ?></strong></td>
            <td data-label="内容">
              <?php if (preg_match('/^(.+)(が(?:入室|退室)しました。)$/usD', $record['message'], $parts)): ?>
                <span><strong><?= h($parts[1]) ?></strong><?= h($parts[2]) ?></span>
              <?php else: ?>
                <span><?= h($record['message']) ?></span>
              <?php endif; ?>
            </td>
            <?php if ($isAdmin): ?>
              <td data-label="操作"><a href="delete_entry_exit_history.php?id=<?= h($record['id']) ?>">削除</a></td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
