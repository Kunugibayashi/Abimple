<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
$variables = [];
foreach (CHARACTER_DICE_FIELDS as $field) {
  if (preg_match('/^free_[1-9]$/D', $field) && isset(CHARACTER_FIELDS[$field])) {
    $variables[] = '{' . CHARACTER_FIELDS[$field][0] . '}';
  }
}
Template::page('ダイス記載', 'manual/templates/dice_info', compact('variables'));
