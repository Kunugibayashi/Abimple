<?php
/** @var array[] $posts */
if (!$posts): ?>
  <p>データがありません。</p>
<?php else: ?>
  <ul class="information-news">
    <?php foreach ($posts as $post): ?>
      <li>
        <?php Template::render('information/templates/parts/date', compact('post')); ?>
        <a class="news-id" data-digit="<?= (int) $post['id'] % 10 ?>" href="<?= h(siteUrl('information/src/view.php?id=' . $post['id'])) ?>"><?= h($post['id']) ?></a>
        <a href="<?= h(siteUrl('information/src/view.php?id=' . $post['id'])) ?>"><?= h($post['title']) ?></a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
