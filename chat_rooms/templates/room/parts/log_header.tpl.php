<?php
/** @var string $directory */
/** @var string $title */
/** @var string $guide */
/** @var array<int, array{full_name: string, character_id?: int, color?: string, background_color?: string}> $participants */
?>
<header class="room-title log-heading">
  <h1><span class="room-heading" tabindex="0"><?= h($title) ?>
    <span class="room-guide" role="tooltip"><?= nl2br(h($guide)) ?></span>
  </span></h1>
  <p><strong>ログ表示</strong>―行<br><strong>ログ更新</strong>0秒</p>
</header>
<section class="room-members">
  <h2>参加者：</h2>
  <p><?php Template::render(Room::template($directory, 'parts/participants'), ['participants' => $participants, 'link' => false, 'separator' => '']); ?></p>
</section>
