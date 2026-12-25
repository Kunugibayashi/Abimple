<?php
/** @var array $user */
/** @var array[] $accounts */
/** @var string $id */
/** @var string $name */
/** @var int $total */
/** @var int $page */
/** @var int $pageCount */
?>
<section class="panel">
  <h1>ユーザー一覧</h1>
  <p>管理ユーザー以外のアカウントを削除できます。</p>
  <form action="?page=1" method="post" class="user-search">
    <input type="hidden" name="token" value="<?= h(Csrf::token('user_search')) ?>">
    <label>ID<input type="text" name="id" value="<?= h($id) ?>" maxlength="<?= h(SEARCH_KEY_LIMIT) ?>"></label>
    <label>ユーザー名<input type="text" name="user_name" value="<?= h($name) ?>" maxlength="<?= h(SEARCH_KEY_LIMIT) ?>"></label>
    <button type="submit">AND検索</button>
    <a href="list.php">条件を解除</a>
  </form>
  <?php if (!$accounts): ?>
    <p>データがありません。</p>
  <?php else: ?>
    <p class="note">全<?= h($total) ?>件（<?= h($page) ?> / <?= h($pageCount) ?>ページ）</p>
    <?php Template::render('templates/parts/pagination', compact('page', 'pageCount')); ?>
    <table class="admin-table">
      <thead><tr><th>ID</th><th>ユーザー名</th><th>作成日</th><th>更新日</th><th>操作</th></tr></thead>
      <tbody>
        <?php foreach ($accounts as $account): ?>
          <tr>
            <td data-label="ID"><?= h($account['id']) ?></td>
            <td data-label="ユーザー名"><?= h($account['user_name']) ?></td>
            <td data-label="作成日"><?php Template::render('templates/parts/date', ['date' => $account['created_at']]); ?></td>
            <td data-label="更新日"><?php Template::render('templates/parts/date', ['date' => $account['updated_at']]); ?></td>
            <td data-label="操作">
              <?php if (AccountDeletion::canDelete($user, $account)): ?>
                <a href="delete.php?id=<?= h($account['id']) ?>&amp;page=<?= h($page) ?>"
                   aria-label="<?= h($account['user_name']) ?>を削除">削除</a>
              <?php else: ?>
                管理者
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php Template::render('templates/parts/pagination', compact('page', 'pageCount')); ?>
  <?php endif; ?>
</section>
