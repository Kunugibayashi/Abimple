<?php
/** @var RoomContext $context */
/** @var array<int, array{full_name: string, character_id?: int, color?: string, background_color?: string}> $participants */
?>
<section class="room-members">
  <h2>参加者：</h2>
  <p class="participant-list"><?php Template::render(Room::template($context->directory, 'parts/participants'), compact('participants') + ['link' => true, 'separator' => '']); ?></p>
</section>
