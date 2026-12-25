<?php
/** @var string $key */
/** @var string $value */
/** @var bool|null $inList */
if (($inList ?? false) && $key === 'url' && $value !== ''
    && !preg_match('/[\x00-\x1f\x7f]/', $value)
    && preg_match('~^(?:https?://|[^:/?#]*[/?#]|[^:/?#]+$)~iD', trim($value))): ?>
  <a href="<?= h($value) ?>" rel="noreferrer noopener" target="_blank">Link</a>
<?php elseif (in_array($key, ['free_10', 'free_11', 'free_12', 'detail'], true)): ?>
  <?= InformationMessage::format($value) ?>
<?php elseif (in_array($key, ['color', 'background_color'], true) && preg_match('/^#[0-9a-f]{6}$/iD', $value)): ?>
  <span class="color-sample" style="color:<?= h($value) ?>"><?= h($value) ?></span>
<?php else: ?>
  <?= nl2br(h($value)) ?>
<?php endif; ?>
