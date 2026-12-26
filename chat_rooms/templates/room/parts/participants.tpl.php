<?php
/** @var array<int, array{full_name: string, character_id?: int, color?: string, background_color?: string}> $participants */
/** @var bool $link */
/** @var string|null $separator */
if (!$participants): ?>なし<?php endif; ?>
<?php foreach (array_values($participants) as $index => $person):
  $style = '';
  foreach (['color' => 'color', 'background_color' => 'background-color'] as $key => $property) {
    if (preg_match('/^#[0-9a-f]{6}$/iD', $person[$key] ?? '')) {
      $style .= $property . ':' . $person[$key] . ';';
    }
  }
  if ($index) echo h($separator ?? '、');
  if ($link): ?>
    <a class="participant" style="<?= h($style) ?>" target="_blank" rel="noopener"
      href="<?= h(siteUrl('characters/src/view.php?id=' . (int) $person['character_id'] . '&from=log')) ?>"><?= h($person['full_name']) ?></a>
  <?php else: ?>
    <span class="participant" style="<?= h($style) ?>"><?= h($person['full_name']) ?></span>
  <?php endif; ?>
<?php endforeach; ?>
