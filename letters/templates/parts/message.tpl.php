<?php
/** @var array $letter */
/** @var bool|null $export */
?>
<article class="letter-message" id="id-letter-<?= h($letter['id']) ?>">
  <dl>
    <?php if ($export ?? false): ?><dt>タイトル</dt><dd><?= h($letter['title']) ?></dd><?php endif; ?>
    <dt>宛先</dt><dd><?= h($letter['to_full_name']) ?></dd>
    <dt>差出人</dt><dd><?= h($letter['from_full_name']) ?></dd>
    <dt>日付</dt><dd><?php Template::render('letters/templates/parts/date', compact('letter')); ?></dd>
    <?php if (isset($letter['status'])): ?>
      <dt>状態</dt><dd><?= h($letter['status']) ?></dd>
    <?php endif; ?>
  </dl>
  <h2><?= h($letter['title']) ?></h2>
  <div class="letter-body"><?= nl2br(h($letter['message'])) ?></div>
</article>
