<?php
/** @var array[] $rooms */
?>
<section class="panel">
  <h1>チャットルーム管理</h1>
  <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
    ここではチャットルームの追加、削除、表示順序の変更を行うことができます。<br>
    その他の詳細設定は各ルームごとの設定画面から行ってください。<br>
    管理者がささやきを閲覧できることを利用者に事前にお知らせください。</p>
  <div class="room-create">
    <a class="button" href="signup.php"><span aria-hidden="true">＋</span> 新規チャットルーム追加</a>
  </div>
  <?php if (!$rooms): ?>
    <p>データがありません。</p>
  <?php else: ?>
    <h2>ルーム一覧</h2>
    <div class="table-wrap">
      <table class="admin-table room-admin-table">
        <thead><tr>
          <th class="cell-action">操作</th><th>roomdir</th><th>一覧に表示するか</th><th>順序</th>
          <th aria-label="トップ"></th><th aria-label="管理画面"></th>
        </tr></thead>
        <tbody>
          <?php foreach ($rooms as $room): ?>
            <tr>
              <td>
                <?php if ($room['state'] === 'active'): ?>
                  <a class="button" href="edit.php?id=<?= h($room['id']) ?>">編集</a>
                <?php else: ?>
                  <strong><?= $room['state'] === 'creating' ? '作成未完了' : '削除未完了' ?></strong>
                <?php endif; ?>
                <a class="button warning" href="delete.php?id=<?= h($room['id']) ?>">削除</a>
              </td>
              <td title="ID <?= h($room['id']) ?>"><?= h($room['room_directory']) ?></td>
              <td><?= $room['published'] ? '表示する' : '表示しない' ?></td>
              <td><?= h($room['display_order']) ?></td>
              <?php if ($room['state'] === 'active'): ?>
                <td><a href="<?= h(RoomContext::endpoint((int) $room['id'], 'room_top')) ?>">トップへ</a></td>
                <td><a href="<?= h(RoomContext::endpoint((int) $room['id'], 'admin')) ?>">管理画面へ</a></td>
              <?php else: ?>
                <td colspan="2"></td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <h2>ルーム設定一覧</h2>
    <?php foreach ($rooms as $room): ?>
      <?php Template::render('chat_rooms/templates/parts/room_settings_summary', [
        'room' => $room, 'settings' => $room['settings'],
      ]); ?>
    <?php endforeach; ?>
  <?php endif; ?>
</section>
