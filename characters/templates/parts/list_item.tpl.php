<?php
/** @var array $entry */
/** @var array<string, array{string, int, bool}> $columns */
/** @var array<int, string> $ownerNames */
/** @var bool $canEdit */
/** @var bool $showOwner */
/** @var bool $showLetter */
?>
<tr>
  <?php if ($canEdit): ?>
    <td data-label="操作">
      <a class="button" href="edit.php?id=<?= h($entry['id']) ?>">編集</a>
      <a class="button warning" href="delete.php?id=<?= h($entry['id']) ?>">削除</a>
    </td>
  <?php endif; ?>
  <?php if ($showLetter): ?>
    <td data-label="私書">
      <a class="letter-button" aria-label="私書送信" title="私書送信"
         href="<?= h(siteUrl('letters/src/send.php?to_character_id=' . $entry['id'])) ?>">
        <span class="letter-icon" aria-hidden="true"></span>
      </a>
    </td>
  <?php endif; ?>
  <?php if ($showOwner): ?>
    <td data-label="<?= h(CHARACTER_ID_LABEL) ?>"><?= h($entry['id']) ?></td>
  <?php endif; ?>
  <?php foreach ($columns as $key => [$label]): ?>
    <td data-label="<?= h($label) ?>">
      <?php if ($key === 'full_name'): ?>
        <a class="character-name" href="view.php?id=<?= h($entry['id']) ?>"><?= h($entry['full_name']) ?></a>
      <?php else: ?>
        <?php Template::render('characters/templates/parts/value', ['key' => $key, 'value' => $entry[$key], 'inList' => true]); ?>
      <?php endif; ?>
    </td>
  <?php endforeach; ?>
  <?php if ($showOwner): ?>
    <td data-label="ユーザーID"><?= h($entry['user_id']) ?></td>
    <td data-label="ユーザー名"><?= h($ownerNames[$entry['user_id']] ?? '') ?></td>
  <?php endif; ?>
  <td data-label="作成日"><?php Template::render('templates/parts/date', ['date' => $entry['created_at']]); ?></td>
  <td data-label="更新日"><?php Template::render('templates/parts/date', ['date' => $entry['updated_at']]); ?></td>
</tr>
