<?php
/** @var array[] $posts */
/** @var bool $isAdmin */
?>
<section class="panel information">
  <h1>お知らせ一覧</h1>
  <?php if ($isAdmin): ?>
    <a class="button" href="signup.php">お知らせ登録</a>
  <?php endif; ?>
  <?php if (!$posts): ?>
    <p>データがありません。</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th scope="col">ID</th>
          <th scope="col">タイトル</th>
          <th scope="col">作成日</th>
          <?php if ($isAdmin): ?><th scope="col">操作</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($posts as $post): ?>
          <tr>
            <td><?= h($post['id']) ?></td>
            <td><a href="view.php?id=<?= h($post['id']) ?>"><?= h($post['title']) ?></a></td>
            <td><?php Template::render('information/templates/parts/date', compact('post')); ?></td>
            <?php if ($isAdmin): ?>
              <td><?php Template::render('information/templates/parts/actions', compact('post')); ?></td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
