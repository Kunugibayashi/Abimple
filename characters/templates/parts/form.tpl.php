<?php
/** @var array $character */
/** @var array<string, array{string, int, bool}> $fields */
/** @var string $action */
/** @var string $tokenName */
/** @var bool $imageEnabled */
?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
  <?php foreach ($fields as $key => [$label, $limit]): ?>
    <?php if (isset(CHARACTER_CHOICES[$key])): ?>
      <?php Template::render('characters/templates/parts/choice', [
        'key' => $key, 'label' => $label, 'value' => $character[$key] ?? '',
      ]); ?>
      <?php continue; ?>
    <?php endif; ?>
    <label><?= h($label) ?><?php if ($key === 'full_name'): ?><span class="required">必須</span><?php endif; ?>
      <?php if ($limit === 10000): ?>
        <textarea name="<?= h($key) ?>" rows="5"><?= h($character[$key] ?? '') ?></textarea>
      <?php elseif (in_array($key, ['color', 'background_color'], true)): ?>
        <?php Template::render('templates/parts/color', ['name' => $key, 'value' => $character[$key], 'label' => $label]); ?>
      <?php else: ?>
        <input name="<?= h($key) ?>" value="<?= h($character[$key] ?? '') ?>" maxlength="<?= h($limit) ?>">
      <?php endif; ?>
    </label>
    <?php if ($key === 'comment'): ?>
      <small>最大 <?= h($limit) ?> 文字。サイトトップに表示されます。</small>
    <?php elseif (in_array($key, ['free_10', 'free_11', 'free_12', 'detail'], true)): ?>
      <small>最大 <?= h($limit) ?> 文字。<?php Template::render('templates/parts/html_help'); ?></small>
    <?php endif; ?>
  <?php endforeach; ?>
  <?php if ($imageEnabled): ?>
    <?php if ($action === 'edit' && $character['image_file'] !== ''): ?>
      <img class="portrait" alt="登録済みの画像" src="profile_image.php?file=<?= h($character['image_file']) ?>">
      <label><input type="checkbox" name="delete_image" value="1">画像を削除</label>
    <?php endif; ?>
    <label>プロフィール画像
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
      <small>JPEG・PNG・WebP・GIF（最大 <?= h(CHARACTER_IMAGE_LIMIT) ?> バイト）</small>
    </label>
  <?php endif; ?>
  <button type="submit"><?= $action === 'signup' ? '登録' : '更新' ?></button>
</form>
<script src="<?= h(assetUrl(siteUrl('assets/js/color.js'))) ?>"></script>
