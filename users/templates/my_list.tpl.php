<?php
/** @var array|null $account */
?>
<section class="panel">
  <h1>ユーザー管理</h1>
  <?php if ($account): ?>
    <dl class="account-details">
      <dt>ID</dt><dd><?= h($account['id']) ?></dd>
      <dt>ユーザー名</dt><dd><?= h($account['user_name']) ?></dd>
      <dt>作成日</dt><dd><?php Template::render('templates/parts/date', ['date' => $account['created_at']]); ?></dd>
      <dt>更新日</dt><dd><?php Template::render('templates/parts/date', ['date' => $account['updated_at']]); ?></dd>
    </dl>
    <nav class="actions">
      <a href="<?= h(siteUrl('characters/src/my_list.php')) ?>">名簿管理</a>
      <?php if (!Administrator::isAdmin($account)): ?>
        <a href="delete.php?id=<?= h($account['id']) ?>">ユーザー削除</a>
      <?php endif; ?>
    </nav>
  <?php else: ?>
    <p>ユーザー情報がありません。</p>
  <?php endif; ?>
</section>
