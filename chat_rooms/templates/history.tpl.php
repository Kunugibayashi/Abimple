<?php
/** @var array[] $records */
/** @var bool $isAdmin */
?>
<section class="panel">
  <h1>チャットルーム入退室履歴</h1>
  <?php if ($isAdmin): ?>
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
      入退室履歴は「削除」のみ可能です。</p>
  <?php endif; ?>
  <?php if (!$records): ?><p>データがありません。</p>
  <?php else: ?>
    <p>最新 100 件を表示しています。</p>
    <div class="table-wrap">
      <table class="record-list history-list">
        <thead><tr>
          <?php if ($isAdmin): ?><th class="cell-action" scope="col">操作</th><?php endif; ?>
          <th scope="col" class="cell-date">日付</th><th scope="col">ルーム</th><th scope="col">入退室</th>
        </tr></thead>
        <tbody>
          <?php foreach ($records as $record): ?>
            <tr>
              <?php if ($isAdmin): ?>
                <td data-label="操作"><a class="button warning" href="delete_entry_exit_history.php?id=<?= h($record['id']) ?>">削除</a></td>
              <?php endif; ?>
              <td data-label="日時"><?php Template::render('templates/parts/date', ['date' => $record['created_at']]); ?></td>
              <td data-label="ルーム"><?= h($record['room_title']) ?></td>
              <td data-label="内容">
                <?php if (preg_match('/\A(.+)(が(?:入室|退室)しました。)\z/us', $record['message'], $parts)): ?>
                  <strong><?= h($parts[1]) ?></strong><?= h($parts[2]) ?>
                <?php else: ?>
                  <?= h($record['message']) ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
