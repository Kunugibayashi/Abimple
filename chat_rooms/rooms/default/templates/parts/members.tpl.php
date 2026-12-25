<?php
/** @var array<int, array{full_name: string, character_id?: int, color?: string, background_color?: string}> $participants */
?>
<section class="room-members">
  <h2>参加者</h2>
  <p><?php Template::render('chat_rooms/templates/parts/participants', ['participants' => $participants, 'link' => true]); ?></p>
</section>
