<?php
/** @var array|null $settings */
/** @var int|null $exitType */
/** @var bool|null $canView */
?>
<span class="room-heading" tabindex="0">
  <span class="log-name"><?= [0 => '', 1 => '【秘匿】', 2 => '【KEYWORD】'][$settings['secret_type'] ?? $exitType] ?><?= h($settings['title'] ?? '') ?></span>
  <?php if (($canView ?? true) && ($settings['guide'] ?? '') !== ''): ?>
    <span class="room-guide" role="tooltip"><?= nl2br(h($settings['guide'])) ?></span>
  <?php endif; ?>
</span>
