<?php
/** @var string[] $errors */
/** @var string $success */
/** @var string|null $detailUrl */
if ($errors): ?>
  <ul class="errors" role="alert">
    <?php foreach ($errors as $error): ?>
      <li>エラー：<?= h($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php if ($success !== ''): ?>
  <p class="success" role="status">
    <?php if (!empty($detailUrl)): ?>
      <a href="<?= h($detailUrl) ?>" title="登録内容を確認"><?= h($success) ?></a>
    <?php else: ?>
      <?= h($success) ?>
    <?php endif; ?>
  </p>
<?php endif; ?>
