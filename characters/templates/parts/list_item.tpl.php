<li>
  <div class="roster-heading">
    <?php if ($admin && !$personal): ?><small><?= h(CHARACTER_ID_LABEL) ?> <?= h($entry['id']) ?></small><?php endif; ?>
    <a class="character-name" href="view.php?id=<?= h($entry['id']) ?>"><?= h($entry['full_name']) ?></a>
    <?php if (!$personal && $user && Letter::isEnabled()): ?>
      <a href="<?= h(siteUrl('letters/src/send.php?to_character_id=' . $entry['id'])) ?>">私書送信</a>
    <?php endif; ?>
    <?php if ($admin && !$personal): ?>
      <span>ユーザーID <?= h($entry['user_id']) ?>　<?= h($ownerNames[$entry['user_id']] ?? '') ?></span>
    <?php endif; ?>
    <?php if ($personal || $admin): ?>
      <a href="edit.php?id=<?= h($entry['id']) ?>">編集</a>
      <a href="delete.php?id=<?= h($entry['id']) ?>">削除</a>
    <?php endif; ?>
  </div>
  <dl class="roster-summary">
    <?php foreach ($fields as $key => [$label, $limit]): ?>
      <?php if ($key !== 'full_name' && $limit !== 10000): ?>
        <div>
          <dt><?= h($label) ?></dt>
          <dd><?php Template::render('characters/templates/parts/value', ['key' => $key, 'value' => $entry[$key], 'inList' => true]); ?></dd>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </dl>
  <small>登録 <?php Template::render('templates/parts/date', ['date' => $entry['created_at']]); ?>　更新 <?php Template::render('templates/parts/date', ['date' => $entry['updated_at']]); ?></small>
</li>
