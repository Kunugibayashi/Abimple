<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var string $query */
/** @var int $visitId */
$showHeading = true;
$privateDraw = false;
for ($number = 1; $number <= 3; $number++): ?>
  <?php $key = 'omikuji_' . $number; ?>
  <?php if (!$settings[$key . '_enabled']) continue; ?>
  <?php if ($showHeading): ?><h3>おみくじ</h3><?php $showHeading = false; endif; ?>
  <?php $privateDraw = $privateDraw || $settings[$key . '_type'] === 1; ?>
<form class="game-form omikuji-form" method="post" action="<?= h($context->url('omikuji', 'api') . $query) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'omikuji', $visitId))) ?>">
  <input type="hidden" name="omikuji_id" value="<?= h($number) ?>">
  <button type="submit"<?= $settings[$key . '_type'] === 1 ? ' class="drawonly-button"' : '' ?>><?= h($settings[$key . '_name']) ?></button>
</form>
<?php endfor; ?>

<?php if ($privateDraw): ?><small>枠ありボタンはささやきで表示されます。</small><?php endif; ?>
