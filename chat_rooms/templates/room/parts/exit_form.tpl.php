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
  <button class="exit-button" type="button" aria-haspopup="dialog" aria-controls="id-exit-dialog">退室する</button>
  <dialog class="exit-dialog" id="id-exit-dialog" aria-labelledby="id-exit-dialog-title" aria-describedby="id-exit-dialog-message">
    <h2 id="id-exit-dialog-title">退室確認</h2>
    <p id="id-exit-dialog-message">本当に退室しますか？</p>
    <div class="exit-dialog-actions">
      <button type="button" autofocus>キャンセル</button>
      <button class="exit-confirm" type="submit">退室する</button>
    </div>
  </dialog>
</form>
