<?php
/** @var string $key */
/** @var string $label */
/** @var string $value */
[$type, $choices] = CHARACTER_CHOICES[$key];
$options = ['' => $type === 'radio' ? '指定なし' : '--------'];
foreach ($choices as $caption => $stored) {
  $options[(string) $stored] = $caption;
}
// 設定変更前の値も、利用者が変更するまでは保持する。
if (!isset($options[$value])) {
  $options[$value] = $value . '（登録済み）';
}
?>
<?php if ($type === 'radio'): ?>
  <fieldset class="choices">
    <legend><?= h($label) ?><span class="optional">任意</span></legend>
    <?php foreach ($options as $stored => $caption): ?>
      <label>
        <input type="radio" name="<?= h($key) ?>" value="<?= h($stored) ?>"<?= (string) $stored === $value ? ' checked' : '' ?>>
        <?= h($caption) ?>
      </label>
    <?php endforeach; ?>
  </fieldset>
<?php else: ?>
  <label><?= h($label) ?><span class="optional">任意</span>
    <select name="<?= h($key) ?>">
      <?php foreach ($options as $stored => $caption): ?>
        <option value="<?= h($stored) ?>"<?= (string) $stored === $value ? ' selected' : '' ?>><?= h($caption) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
<?php endif; ?>
