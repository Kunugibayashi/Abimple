<?php
/** @var array[] $characters */
/** @var array<string, array{string, int, bool}> $fields */
if (!$characters): ?><p class="note">データがありません。</p><?php endif; ?>
<?php foreach ($characters as $entry): ?>
  <?php $url = siteUrl('characters/src/view.php?id=' . $entry['id']); ?>
  <div class="news-row">
    <?php Template::render('templates/parts/date', ['date' => $entry['updated_at']]); ?>
    <a class="news-id" data-digit="<?= (int) $entry['id'] % 10 ?>" href="<?= h($url) ?>"><?= h($entry['id']) ?></a>
    <a href="<?= h($url) ?>"><?= h($entry['full_name']) ?></a>
    <?php if (isset($fields['comment']) && $entry['comment'] !== ''): ?>
      <a href="<?= h($url) ?>"><?= h($entry['comment']) ?></a>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
