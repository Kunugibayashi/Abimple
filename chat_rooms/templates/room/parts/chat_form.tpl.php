<?php
/** @var RoomContext $context */
/** @var array $entry */
/** @var int $characterId */
/** @var int $visitId */
/** @var string $query */
/** @var array{minutes: int, elapsed: int}|null $replyWarning */
/** @var array<int, array{character_id: int, full_name: string}> $recipients */
?>
<p id="id-log-error" role="alert"></p>
<div class="chat-fields">
  <div class="chat-name"><span class="speaker-label">名前</span><strong><?= h($entry['full_name']) ?></strong></div>
  <?php if (CHAT_WHISPER_MODE === 1): ?>
    <label for="id-recipient">ささやき宛先
      <select id="id-recipient" form="id-chat-form" name="recipient_id">
        <option value="0">なし</option>
        <?php foreach ($recipients as $person): ?>
          <option value="<?= h($person['character_id']) ?>"><?= h($person['full_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  <?php endif; ?>
</div>
<form id="id-chat-form" class="chat-form" method="post" action="<?= h($context->url('chat', 'api') . $query) ?>"
      data-heartbeat="<?= h($context->url('chat_heartbeat', 'api') . $query) ?>"
      data-token="<?= h(Csrf::token(RoomEntry::token($context, 'heartbeat', $visitId))) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'speak', $visitId))) ?>">
  <label><span>発言</span><textarea name="message" id="id-message" aria-describedby="id-reply-warning" rows="3" maxlength="3000" placeholder="Ctrl+Enterで発言可能" title="Ctrl／Command＋Enterで送信"></textarea>
    <small id="id-reply-warning" role="status" hidden
           data-warning="<?= h(json_encode($replyWarning, JSON_THROW_ON_ERROR)) ?>"></small>
    <small>最大 3000 文字。<?php Template::render('templates/parts/html_help'); ?></small>
  </label>
  <input type="hidden" id="id-backup-mes">
  <div class="chat-tools chat-buttons">
    <button type="submit">発言</button>
    <button type="button" id="id-restore-message">発言復元</button>
    <?php if (CHAT_WHISPER_MODE === 1): ?>
      <button type="button" id="id-update-recipients" data-url="<?= h($context->url('update_whisper_list', 'api') . $query) ?>"
              data-token="<?= h(Csrf::token(RoomEntry::token($context, 'recipients', $visitId))) ?>">ささやき宛先更新</button>
    <?php endif; ?>
    <button type="button" id="id-refresh-logs">リロード</button>
  </div>
  <p id="id-result-mes" role="alert"></p>
</form>
<script src="<?= h(assetUrl(siteUrl('assets/js/color.js'))) ?>"></script>
