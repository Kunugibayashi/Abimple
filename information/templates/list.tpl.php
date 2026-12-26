<?php
/** @var array[] $posts */
/** @var bool $isAdmin */
?>
<section class="panel information">
  <h1>お知らせ一覧</h1>
  <?php if ($isAdmin): ?>
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
      「操作」のカラムは管理ユーザーのみ表示されます。<br>
      管理ユーザーはお知らせ一覧から「編集」「削除」が可能です。</p>
  <?php endif; ?>
  <?php if (!$posts): ?>
    <p>データがありません。</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <?php if ($isAdmin): ?><th scope="col" class="cell-action">操作</th><?php endif; ?>
            <th scope="col" class="cell-id">ID</th>
            <th scope="col" class="cell-title">タイトル</th>
            <th scope="col" class="cell-date">作成日</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($posts as $post): ?>
            <tr>
              <?php if ($isAdmin): ?>
                <td><?php Template::render('information/templates/parts/actions', compact('post')); ?></td>
              <?php endif; ?>
              <td><?= h($post['id']) ?></td>
              <td><a href="view.php?id=<?= h($post['id']) ?>"><?= h($post['title']) ?></a></td>
              <td><?php Template::render('information/templates/parts/date', compact('post')); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
