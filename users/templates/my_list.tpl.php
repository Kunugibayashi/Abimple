<?php
/** @var array|null $account */
?>
<section class="panel">
  <h1>ユーザー管理</h1>
  <?php if (Administrator::isAdmin($account)): ?>
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
      管理ユーザーは<strong class="point">管理者以外のすべてのユーザーの「削除」が可能</strong>です。</p>
  <?php endif; ?>
  <p>ユーザーは「削除」のみ可能です。</p>
  <?php if ($account): ?>
    <div class="table-wrap">
      <table class="admin-table account-list">
        <thead><tr><th class="cell-action">操作</th><th class="cell-id">id</th><th>ユーザー名</th><th class="cell-date">作成日</th><th class="cell-date">更新日</th></tr></thead>
        <tbody><tr>
          <td>
            <?php if (!Administrator::isAdmin($account)): ?>
              <a class="button warning" href="delete.php?id=<?= h($account['id']) ?>">削除</a>
            <?php endif; ?>
          </td>
          <td><?= h($account['id']) ?></td>
          <td><?= h($account['user_name']) ?></td>
          <td><?php Template::render('templates/parts/date', ['date' => $account['created_at']]); ?></td>
          <td><?php Template::render('templates/parts/date', ['date' => $account['updated_at']]); ?></td>
        </tr></tbody>
      </table>
    </div>
  <?php else: ?>
    <p>ユーザー情報がありません。</p>
  <?php endif; ?>
</section>
