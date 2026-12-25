<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var string $query */
/** @var int $visitId */
if ($settings['deck_enabled']): ?>
<form class="game-form deck-form" method="post" action="<?= h($context->url('deck', 'api') . $query) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'deck', $visitId))) ?>">
  <button type="submit"<?= $settings['deck_type'] === 1 ? ' class="drawonly-button"' : '' ?>><?= h($settings['deck_name']) ?></button>
</form>
<form class="game-form reset-deck-form" method="post" action="<?= h($context->url('reset_deck', 'api') . $query) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'reset_deck', $visitId))) ?>">
  <button type="submit">山札リセット</button>
</form>
<?php endif; ?>
