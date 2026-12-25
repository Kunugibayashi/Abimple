<?php
/** @var RoomContext $context */
/** @var array $entry */
/** @var int $visitId */
?>
<form class="exit-form" method="post" action="<?= h($context->visitUrl('room_exit', $entry)) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'exit', $visitId))) ?>">
  <select name="announce" aria-label="退室メッセージ">
    <option value="1">退室メッセージを表示する</option>
    <option value="0">退室メッセージを表示しない</option>
  </select>
  <button class="exit-button" type="submit">退室する</button>
</form>
