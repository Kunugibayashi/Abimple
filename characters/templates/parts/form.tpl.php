<?php
/** @var array $character */
/** @var array<string, array{string, int, bool}> $fields */
/** @var string $action */
/** @var string $tokenName */
/** @var bool $imageEnabled */
?>
<form class="character-form" method="post" enctype="multipart/form-data">
  <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
  <?php if ($action === 'edit'): ?>
    <p><strong><?= h(CHARACTER_ID_LABEL) ?></strong><br><?= h($character['id']) ?></p>
  <?php endif; ?>
  <?php foreach ($fields as $key => [$label, $limit]): ?>
    <?php if (($key === 'color' && $label === '文字色') || ($key === 'background_color' && $label === '背景色')): ?>
      <?php $label = '基本' . $label; ?>
    <?php endif; ?>
    <?php if (isset(CHARACTER_CHOICES[$key])): ?>
      <?php Template::render('characters/templates/parts/choice', [
        'key' => $key, 'label' => $label, 'value' => $character[$key] ?? '',
      ]); ?>
      <?php continue; ?>
    <?php endif; ?>
    <label><?= h($label) ?><?php if ($key === 'full_name'): ?><span class="required">必須</span><?php else: ?><span class="optional">任意</span><?php endif; ?>
      <?php if (Character::isLongText($key)): ?><span class="html-mark">HTML可</span><?php endif; ?>
      <?php if (Character::isLongText($key)): ?>
        <textarea name="<?= h($key) ?>" rows="2"><?= h($character[$key] ?? '') ?></textarea>
      <?php elseif (in_array($key, ['color', 'background_color'], true)): ?>
        <span class="color-fields"><?php Template::render('templates/parts/color', ['name' => $key, 'value' => $character[$key], 'label' => $label]); ?></span>
      <?php else: ?>
        <input name="<?= h($key) ?>" value="<?= h($character[$key] ?? '') ?>" maxlength="<?= h($limit) ?>">
      <?php endif; ?>
      <?php if (in_array($key, ['color', 'background_color'], true)): ?>
        <small>文字色コードを入力。右側アイコンで色選択できます。</small>
      <?php elseif (!Character::isLongText($key) && $key !== 'comment'): ?>
        <small>最大 <?= h($limit) ?> 文字</small>
      <?php endif; ?>
    </label>
    <?php if ($key === 'comment'): ?>
      <small>最大 <?= h($limit) ?> 文字。サイトトップに表示されます。</small>
    <?php elseif (Character::isLongText($key)): ?>
      <small>最大 <?= h($limit) ?> 文字。<?php Template::render('templates/parts/html_help'); ?></small>
    <?php endif; ?>
    <?php if ($key === 'background_color' && $imageEnabled): ?>
      <?php if ($action === 'edit' && $character['image_file'] !== ''): ?>
        <img class="portrait" alt="登録済みの画像" src="profile_image.php?file=<?= h($character['image_file']) ?>">
        <label><input type="checkbox" name="delete_image" value="1">画像ファイルを削除する</label>
      <?php endif; ?>
      <label>名簿画像<span class="optional">任意</span>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
        <small>画像サイズは最大 <?= h(CHARACTER_IMAGE_LIMIT / 1048576) ?> MBです。JPEG・PNG・WebP・GIFに対応しています。
          <?php if ($action === 'edit'): ?>削除せずにファイルを選択した場合は上書きされます。<?php endif; ?></small>
      </label>
    <?php endif; ?>
  <?php endforeach; ?>
  <button type="submit"><?= $action === 'signup' ? '登録' : '更新' ?></button>
</form>
<script src="<?= h(assetUrl(siteUrl('assets/js/color.js'))) ?>"></script>
