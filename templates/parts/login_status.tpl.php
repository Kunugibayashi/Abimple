<?php
/** @var array|null $user */
?>
<div class="account-status">
  <?php if ($user): ?>
    <span><?= h($user['id']) ?>:<?= h($user['user_name']) ?>でログイン中...</span>
  <?php endif; ?>
</div>
