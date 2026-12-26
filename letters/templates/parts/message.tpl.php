<?php
/** @var array $letter */
/** @var string|null $replyUrl */
/** @var string|null $deleteUrl */
?>
<article class="letter-message" id="id-letter-<?= h($letter['id']) ?>">
  <header class="letter-heading">
    <span aria-hidden="true">■</span>
    <h2><?= h($letter['title']) ?></h2>
    <?php Template::render('letters/templates/parts/date', compact('letter')); ?>
  </header>
  <div class="letter-content">
    <div>
      <dl class="letter-details">
        <div><dt>差出人</dt><dd><?= h($letter['from_full_name']) ?></dd></div>
        <div><dt>宛先</dt><dd><?= h($letter['to_full_name']) ?></dd></div>
        <?php if (isset($letter['status'])): ?>
          <div><dt>状態</dt><dd><?= h($letter['status']) ?></dd></div>
        <?php endif; ?>
      </dl>
      <div class="letter-body"><?= nl2br(h($letter['message'])) ?></div>
    </div>
    <?php if (!empty($replyUrl) || !empty($deleteUrl)): ?>
      <div class="letter-actions">
        <?php if (!empty($replyUrl)): ?><a class="button" href="<?= h($replyUrl) ?>">返信</a><?php endif; ?>
        <?php if (!empty($deleteUrl)): ?><a class="button warning" href="<?= h($deleteUrl) ?>">削除</a><?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</article>
