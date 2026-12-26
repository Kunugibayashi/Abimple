<?php
/** @var array|null $user */
/** @var bool $admin */
/** @var array[] $records */
/** @var int $page */
/** @var int $pageCount */
/** @var int $total */
?>
<section class="panel">
  <h1>ログ倉庫</h1>
  <?php if ($admin): ?>
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
    管理ユーザーは<strong class="point">ログの「削除」のみが可能</strong>です。<br>
    出力されたログファイルは chat_log_html/files/ 配下に保存されます。</p>
  <?php endif; ?>
  <?php if (!$records): ?>
    <p>データがありません。</p>
  <?php else: ?>
    <?php if ($user): ?>
      <p class="export-wrap"><a class="button download-button" href="download.php?mode=index">ローカル用IndexファイルDL</a>　<a class="button download-button" href="download.php?mode=zip">一括DL</a></p>
    <?php endif; ?>
    <?php Template::render('templates/parts/pagination', compact('page', 'pageCount', 'total')); ?>
    <table class="archive-list">
      <thead><tr>
        <?php if ($admin): ?><th scope="col" class="cell-action">操作</th><th scope="col" class="cell-id">id</th><?php endif; ?>
        <th scope="col" class="cell-date">作成日</th><th scope="col">ルーム</th><th scope="col">参加者</th><th scope="col">DL</th>
      </tr></thead>
      <tbody>
        <?php foreach ($records as $record): $exists = LogWarehouse::path($record); ?>
          <tr>
            <?php if ($admin): ?>
              <td><a class="button warning" href="delete.php?id=<?= h($record['id']) ?>">削除</a></td>
              <td class="archive-id"><?= h($record['id']) ?></td>
            <?php endif; ?>
            <td class="archive-date"><?php Template::render('templates/parts/date', ['date' => $record['created_at']]); ?></td>
            <td class="archive-room"><?php if ($exists): ?><a href="download.php?id=<?= h($record['id']) ?>"><?= h($record['room_title']) ?></a>
                <?php else: ?><?= h($record['room_title']) ?><?php endif; ?></td>
            <td class="archive-members"><?php Template::render('chat_log_html/templates/participants', ['stored' => $record['participants']]); ?></td>
            <td class="archive-download"><?php if ($exists): ?><a href="download.php?mode=file&amp;id=<?= h($record['id']) ?>">DL</a>
                <?php else: ?>ファイル無し<?php endif; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php Template::render('templates/parts/pagination', compact('page', 'pageCount')); ?>
  <?php endif; ?>
</section>
