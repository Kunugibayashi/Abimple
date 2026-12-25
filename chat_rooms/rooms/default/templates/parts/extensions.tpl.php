<?php
/** @var RoomContext $context */
$installed = RoomExtensions::discover($context->directory); ?>
<?php if ($installed): ?>
  <p class="room-extensions">拡張機能　<?= h(implode('、', array_column($installed, 'name'))) ?></p>
<?php endif; ?>
