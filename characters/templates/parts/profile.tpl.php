<?php
/** @var array $character */
/** @var array<string, array{string, int, bool}> $fields */
?>
<dl class="profile">
  <dt><?= h(CHARACTER_ID_LABEL) ?></dt>
  <dd><?= h($character['id']) ?></dd>
  <?php foreach ($fields as $key => [$label]): ?>
    <dt<?= Character::isLongText($key) ? ' class="long-label"' : '' ?>><?= h($label) ?></dt>
    <dd><?php Template::render('characters/templates/parts/value', ['key' => $key, 'value' => $character[$key] ?? '']); ?></dd>
  <?php endforeach; ?>
</dl>
