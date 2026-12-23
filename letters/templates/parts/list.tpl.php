<?php if (!$letters): ?>
  <p>データがありません。</p>
<?php else: ?>
  <ol class="letter-list">
    <?php foreach ($letters as $letter): ?>
      <?php
      $url = $box === 'public'
        ? 'public_view.php?to_character_id=' . $letter['to_character_id']
        : $box . '_view.php?id=' . $letter['id'];
      ?>
      <li>
        <a class="letter-title" href="<?= h($url) ?>"><?= h($letter['title']) ?></a>
        <span>宛先　<?= h($letter['to_full_name']) ?></span>
        <span>差出人　<?= h($letter['from_full_name']) ?></span>
        <?php Template::render('letters/templates/parts/date', compact('letter')); ?>
        <?php if (isset($letter['status'])): ?><strong><?= h($letter['status']) ?></strong><?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
<?php endif; ?>
