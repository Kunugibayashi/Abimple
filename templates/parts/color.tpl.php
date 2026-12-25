<?php
/** @var string $name */
/** @var string $label */
/** @var string $value */
?>
<input type="text" name="<?= h($name) ?>" value="<?= h($value) ?>" maxlength="7"
       pattern="#[0-9A-Fa-f]{6}" placeholder="#000000" data-color-code required>
<input type="color" value="<?= h($value) ?>" aria-label="<?= h($label) ?>を選択" data-color-picker>
