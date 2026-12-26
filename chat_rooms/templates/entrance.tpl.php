<?php
/** @var bool $isAdmin */
/** @var array[] $rooms */
?>
<section class="panel" data-room-list-url="<?= h(siteUrl('chat_rooms/src/news.php')) ?>">
  <h1>チャットルーム一覧</h1>
  <?php if ($isAdmin): ?><p class="admin-notice"><strong>管理ユーザーでログインしています。</strong></p><?php endif; ?>
  <?php Template::render('chat_rooms/templates/parts/room_list', compact('rooms')); ?>
</section>
<script defer src="<?= h(assetUrl(siteUrl('chat_rooms/js/entrance.js'))) ?>"></script>
