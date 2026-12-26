<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/init.php';
$variables = [];
foreach (Character::diceFields() as $label) {
  $variables[] = '{' . $label . '}';
}
Template::page('Chatダイスについて', 'manual/templates/dice_info', compact('variables'));
