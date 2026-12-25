<?php
/** @var array[] $rooms */
?>
<section class="panel">
  <h1>ルーム管理</h1>
  <nav class="actions"><a class="button" href="signup.php">ルーム作成</a><a href="entry_exit_history_list.php">入退室履歴</a></nav>
  <p class="note">管理者がささやきを閲覧できることを利用者に事前にお知らせください。</p>
  <?php if (!$rooms): ?>
    <p>登録されたルームはありません。</p>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>ID</th><th>ルーム識別子</th><th>掲載設定</th><th>表示順</th><th>操作</th></tr></thead>
      <tbody>
        <?php foreach ($rooms as $room): ?>
          <tr>
            <td data-label="ID"><?= h($room['id']) ?></td>
            <td data-label="ルーム識別子"><?= h($room['room_directory']) ?></td>
            <td data-label="掲載設定"><?= $room['published'] ? '掲載' : '非掲載' ?></td>
            <td data-label="表示順"><?= h($room['display_order']) ?></td>
            <td data-label="操作">
              <div class="room-actions">
                <?php if ($room['state'] === 'active'): ?>
                  <a href="edit.php?id=<?= h($room['id']) ?>">編集</a>
                  <?php $base = siteUrl('chat_rooms/rooms/' . $room['room_directory'] . '/src/'); ?>
                  <a href="<?= h($base) ?>room_top.php?room_id=<?= h($room['id']) ?>">トップへ</a>
                  <a href="<?= h($base) ?>admin.php?room_id=<?= h($room['id']) ?>">管理画面へ</a>
                <?php else: ?>
                  <strong><?= $room['state'] === 'creating' ? '作成未完了' : '削除未完了' ?></strong>
                <?php endif; ?>
                <a href="delete.php?id=<?= h($room['id']) ?>">削除</a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
