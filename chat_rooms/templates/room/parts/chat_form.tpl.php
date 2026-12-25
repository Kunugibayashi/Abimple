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
<?php if (CHAT_ROOM_SHOW_ONLINE === 1): ?>
  <p id="id-viewers"<?= $online === null ? ' hidden' : '' ?>>閲覧者　<span id="id-onlinecount"><?= h($online) ?></span>人</p>
<?php endif; ?>
<form id="id-chat-form" class="chat-form" method="post" action="<?= h($context->url('chat', 'api') . $query) ?>"
      data-heartbeat="<?= h($context->url('chat_heartbeat', 'api') . $query) ?>"
      data-token="<?= h(Csrf::token(RoomEntry::token($context, 'heartbeat', $visitId))) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'speak', $visitId))) ?>">
  <?php if (CHAT_WHISPER_MODE === 1): ?>
    <div class="chat-tools">
      <label for="id-recipient">宛先</label>
      <select id="id-recipient" name="recipient_id">
        <option value="0">全員に発言</option>
        <?php foreach ($recipients as $person): ?>
          <option value="<?= h($person['character_id']) ?>">ささやき　<?= h($person['full_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="button" id="id-update-recipients" data-url="<?= h($context->url('update_whisper_list', 'api') . $query) ?>"
              data-token="<?= h(Csrf::token(RoomEntry::token($context, 'recipients', $visitId))) ?>">宛先更新</button>
    </div>
  <?php endif; ?>
  <label>発言 <small>3,000文字まで・Ctrl／Command＋Enterで送信</small><textarea name="message" id="id-message" rows="3" maxlength="3000"></textarea></label>
  <?php Template::render('templates/parts/html_help'); ?>
  <label class="chat-detail">備考 <input name="memo" maxlength="200" value="<?= h($entry['memo']) ?>"></label>
  <input type="hidden" id="id-backup-mes">
  <div>
    <button type="submit">発言</button>
    <button type="button" id="id-restore-message">発言復元</button>
  </div>
  <p id="id-result-mes" role="alert"></p>
</form>
<div class="chat-tools">
  <form class="chat-detail" id="id-color-form" action="<?= h($context->url('set_color', 'api') . $query) ?>" method="post">
    <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'color', $visitId))) ?>">
    <label>文字色 <?php Template::render('templates/parts/color', [
      'name' => 'color', 'value' => $entry['color'], 'label' => '文字色',
    ]); ?></label>
    <label>背景色 <?php Template::render('templates/parts/color', [
      'name' => 'background_color', 'value' => $entry['background_color'], 'label' => '背景色',
    ]); ?></label>
    <button type="submit">色を変更</button>
  </form>
  <label class="chat-detail">ログ行数
    <select id="id-lognum">
      <?php foreach ([25, 50, 100] as $limit): ?>
        <option value="<?= h($limit) ?>"><?= h($limit) ?>行</option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="chat-detail">更新間隔
    <select id="id-logsec">
      <option value="25">25秒</option>
      <option value="60">60秒</option>
      <option value="0">手動</option>
    </select>
  </label>
  <label class="chat-detail"><input type="checkbox" id="id-bell" checked
    data-sound="<?= h(assetUrl(siteUrl('assets/sound/' . rawurlencode(CHAT_SOUND_FILE)))) ?>"> ベル通知</label>
  <?php if ($canView): ?><a href="<?= h($context->url('download_current_log', 'download') . $query) ?>">現行ログDL</a><?php endif; ?>
  <a href="<?= h($context->visitUrl('edit_list', $entry)) ?>" target="_blank" rel="noopener">発言編集</a>
  <button type="button" id="id-display-mode" aria-pressed="false">簡易表示</button>
  <button type="button" id="id-refresh-logs">ログ更新</button>
</div>
<script src="<?= h(assetUrl(siteUrl('assets/js/color.js'))) ?>"></script>
