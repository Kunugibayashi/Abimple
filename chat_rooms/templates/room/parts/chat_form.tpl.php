<?php
/** @var RoomContext $context */
/** @var array $entry */
/** @var int $characterId */
/** @var int $visitId */
/** @var string $query */
/** @var int|null $online */
/** @var array<int, array{character_id: int, full_name: string}> $recipients */
/** @var bool $canView */
?>
<p id="id-log-error" role="alert"></p>
<div class="chat-tools">
  <?php if (CHAT_ROOM_SHOW_ONLINE === 1): ?>
    <span id="id-viewers"<?= $online === null ? ' hidden' : '' ?>>閲覧者　<span id="id-onlinecount"><?= h($online) ?></span>人</span>
  <?php endif; ?>
  <?php if ($canView): ?><a href="<?= h($context->url('download_current_log', 'download') . $query) ?>">現行ログDL</a><?php endif; ?>
  <a href="<?= h($context->visitUrl('edit_list', $entry)) ?>" target="_blank" rel="noopener">発言編集</a>
</div>
<div class="chat-tools">
  <span class="speaker-label">名前</span>
  <strong><?= h($entry['full_name']) ?></strong>
  <?php if (CHAT_WHISPER_MODE === 1): ?>
    <label for="id-recipient">ささやき宛先</label>
    <select id="id-recipient" form="id-chat-form" name="recipient_id">
      <option value="0">なし</option>
      <?php foreach ($recipients as $person): ?>
        <option value="<?= h($person['character_id']) ?>"><?= h($person['full_name']) ?></option>
      <?php endforeach; ?>
    </select>
  <?php endif; ?>
</div>
<form class="chat-detail" id="id-color-form" action="<?= h($context->url('set_color', 'api') . $query) ?>" method="post">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'color', $visitId))) ?>">
  <label>文字色 <?php Template::render('templates/parts/color', [
    'name' => 'color', 'value' => $entry['color'], 'label' => '文字色',
  ]); ?></label>
  <label>背景色 <?php Template::render('templates/parts/color', [
    'name' => 'background_color', 'value' => $entry['background_color'], 'label' => '背景色',
  ]); ?></label>
</form>
<form id="id-chat-form" class="chat-form" method="post" action="<?= h($context->url('chat', 'api') . $query) ?>"
      data-heartbeat="<?= h($context->url('chat_heartbeat', 'api') . $query) ?>"
      data-token="<?= h(Csrf::token(RoomEntry::token($context, 'heartbeat', $visitId))) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'speak', $visitId))) ?>">
  <label>発言<textarea name="message" id="id-message" rows="3" maxlength="3000" placeholder="Ctrl+Enterで発言可能" title="Ctrl／Command＋Enterで送信"></textarea>
    <small>最大 3000 文字。<?php Template::render('templates/parts/html_help'); ?></small>
  </label>
  <label class="chat-detail">備考<input name="memo" maxlength="200" value="<?= h($entry['memo']) ?>"><small>最大 200 文字。</small></label>
  <input type="hidden" id="id-backup-mes">
  <div class="chat-tools chat-detail">
    <label>ログ行数
      <select id="id-lognum">
        <?php foreach ([25, 50, 100] as $limit): ?>
          <option value="<?= h($limit) ?>"><?= h($limit) ?>行</option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>リロード時間
      <select id="id-logsec">
        <option value="25">25秒</option>
        <option value="60">60秒</option>
        <option value="0">手動</option>
      </select>
    </label>
    <label>ベル通知
      <select id="id-bell" data-sound="<?= h(assetUrl(siteUrl('assets/sound/' . rawurlencode(CHAT_SOUND_FILE)))) ?>">
        <option value="on">ON</option>
        <option value="off">OFF</option>
      </select>
    </label>
  </div>
  <div class="chat-tools chat-buttons">
    <button type="submit">発言</button>
    <button type="button" id="id-restore-message">発言復元</button>
    <button type="submit" form="id-color-form" class="chat-detail">設定色変更</button>
    <?php if (CHAT_WHISPER_MODE === 1): ?>
      <button type="button" id="id-update-recipients" data-url="<?= h($context->url('update_whisper_list', 'api') . $query) ?>"
              data-token="<?= h(Csrf::token(RoomEntry::token($context, 'recipients', $visitId))) ?>">ささやき宛先更新</button>
    <?php endif; ?>
    <button type="button" id="id-refresh-logs">リロード</button>
    <button type="button" id="id-display-mode" aria-pressed="false" title="簡易表示">表示切替</button>
  </div>
  <p id="id-result-mes" role="alert"></p>
</form>
<script src="<?= h(assetUrl(siteUrl('assets/js/color.js'))) ?>"></script>
