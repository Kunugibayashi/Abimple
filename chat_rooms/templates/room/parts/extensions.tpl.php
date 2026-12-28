<?php
/** @var RoomContext $context */
/** @var array<string, array{name: string, admin_url?: string}>|null $installed */
$installed ??= RoomExtensions::discover($context->directory);
?>
<?php if (array_column($installed, 'admin_url')): ?>
  <p class="room-extensions room-extension-actions">
    <span>拡張機能</span>
    <?php foreach ($installed as $item): ?>
      <?php if (isset($item['admin_url'])): ?>
        <a class="button download-button" href="<?= h($item['admin_url']) ?>"><?= h($item['name']) ?>の設定</a>
      <?php else: ?>
        <span><?= h($item['name']) ?></span>
      <?php endif; ?>
    <?php endforeach; ?>
  </p>
<?php elseif ($installed): ?>
  <p class="room-extensions">拡張機能　<?= h(implode('、', array_column($installed, 'name'))) ?></p>
<?php endif; ?>
