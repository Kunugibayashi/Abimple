<?php
/** @var string[] $errors */
/** @var string $success */
if ($errors): ?>
  <ul class="errors" role="alert">
    <?php foreach ($errors as $error): ?>
      <li><?= h($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php if ($success !== ''): ?>
  <p class="success" role="status"><?= h($success) ?></p>
<?php endif; ?>
