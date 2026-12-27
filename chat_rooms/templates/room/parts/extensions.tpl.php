<?php
/** @var RoomContext $context */
/** @var array[]|null $installed */
$installed ??= RoomExtensions::discover($context->directory); ?>
<?php if ($installed): ?>
  <p class="room-extensions">拡張機能　<?= h(implode('、', array_column($installed, 'name'))) ?></p>
<?php endif; ?>
