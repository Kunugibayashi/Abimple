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
  <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
      管理ユーザーは<strong class="point">管理者以外のすべてのユーザーの「削除」が可能</strong>です。</p>
  <p>ユーザーは「削除」のみ可能です。</p>
  <form action="?page=1" method="post" class="user-search">
    <input type="hidden" name="token" value="<?= h(Csrf::token('user_search')) ?>">
    <label><span>id</span><input type="text" name="id" value="<?= h($id) ?>" maxlength="<?= h(SEARCH_KEY_LIMIT) ?>"></label>
    <label><span>ユーザー名</span><input type="text" name="user_name" value="<?= h($name) ?>" maxlength="<?= h(SEARCH_KEY_LIMIT) ?>"></label>
    <div class="actions">
      <button type="submit">AND検索</button>
      <a href="list.php">条件を解除</a>
    </div>
  </form>
  <?php if (!$accounts): ?>
    <p>データがありません。</p>
  <?php else: ?>
    <p class="page-summary">合計 <?= h($total) ?> 件　<?= h($page) ?> / <?= h($pageCount) ?> ページを表示</p>
    <?php Template::render('templates/parts/pagination', compact('page', 'pageCount')); ?>
    <div class="table-wrap">
      <table class="admin-table account-list">
        <thead><tr><th class="cell-action">操作</th><th class="cell-id">id</th><th>ユーザー名</th><th class="cell-date">作成日</th><th class="cell-date">更新日</th></tr></thead>
        <tbody>
          <?php foreach ($accounts as $account): ?>
            <tr>
              <td data-label="操作">
                <?php if (AccountDeletion::canDelete($user, $account)): ?>
                  <a class="button warning" href="delete.php?id=<?= h($account['id']) ?>&amp;page=<?= h($page) ?>"
                     aria-label="<?= h($account['user_name']) ?>を削除">削除</a>
                <?php else: ?>
                  管理者
                <?php endif; ?>
              </td>
              <td data-label="id"><?= h($account['id']) ?></td>
              <td data-label="ユーザー名"><?= h($account['user_name']) ?></td>
              <td data-label="作成日"><?php Template::render('templates/parts/date', ['date' => $account['created_at']]); ?></td>
              <td data-label="更新日"><?php Template::render('templates/parts/date', ['date' => $account['updated_at']]); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php Template::render('templates/parts/pagination', compact('page', 'pageCount')); ?>
  <?php endif; ?>
</section>
