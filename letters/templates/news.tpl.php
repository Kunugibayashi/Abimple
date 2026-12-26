<?php
/** @var array[] $letters */
/** @var bool $isPublic */
if (!$letters): ?>
  <p>データがありません。</p>
<?php else: ?>
  <ul class="letter-list">
    <?php foreach ($letters as $letter): ?>
      <?php
      $url = $isPublic
        ? 'public_view.php?to_character_id=' . $letter['to_character_id'] . '#id-letter-' . $letter['id']
        : 'inbox_view.php?id=' . $letter['id'];
      ?>
      <li>
        <a class="news-id" data-digit="<?= (int) $letter['id'] % 10 ?>" href="<?= h(siteUrl('letters/src/' . $url)) ?>"><?= h($letter['id']) ?></a>
        <span aria-label="宛先"><?= h($letter['to_full_name']) ?></span>
        <span aria-label="差出人"><?= h($letter['from_full_name']) ?></span>
        <a class="letter-title" href="<?= h(siteUrl('letters/src/' . $url)) ?>"><?= h($letter['title']) ?></a>
        <?php Template::render('letters/templates/parts/date', compact('letter')); ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
