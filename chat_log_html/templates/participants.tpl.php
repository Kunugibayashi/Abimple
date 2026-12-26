<?php
/** @var string $stored */
// 旧版の倉庫には名前を連結した文字列だけがある。
$members = json_decode($stored, true)['members'] ?? null;
$valid = is_array($members) && array_is_list($members);
if ($valid) {
  foreach ($members as $person) {
    if (!is_array($person) || !is_string($person['full_name'] ?? null)
        || !is_string($person['color'] ?? '') || !is_string($person['background_color'] ?? '')) {
      $valid = false;
      break;
    }
  }
}
if ($valid) {
  ?>
  <div class="archive-names">
    <?php Template::render('chat_rooms/templates/parts/participants', [
      'participants' => $members, 'link' => false, 'separator' => '',
    ]); ?>
  </div>
  <?php
} else {
  echo h($stored);
}
