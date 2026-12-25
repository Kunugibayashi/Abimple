<?php
/** @var array[] $rooms */
?>
<section class="panel">
  <h1>チャットルーム一覧</h1>
  <?php Template::render('chat_rooms/templates/parts/room_list', compact('rooms')); ?>
</section>
<script defer src="<?= h(assetUrl(siteUrl('chat_rooms/js/entrance.js'))) ?>"></script>
