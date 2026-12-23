<?php $query = '?room_id=' . $context->id . '&character_id=' . $characterId . '&visit_id=' . $visitId
  . (isset($screenId) ? '&extension_id=' . $screenId : ''); ?>
<p id="id-log-error" role="alert"></p>
<?php if (CHAT_ROOM_SHOW_ONLINE === 1): ?>
  <p id="viewers"<?= $online === null ? ' hidden' : '' ?>>閲覧者　<span id="id-onlinecount"><?= h($online) ?></span>人</p>
<?php endif; ?>
<form id="chat-form" class="chat-form" method="post" action="../api/chat.php<?= h($query) ?>"
      data-heartbeat="../api/chat_heartbeat.php<?= h($query) ?>"
      data-token="<?= h(Csrf::token(RoomEntry::token($context, 'heartbeat', $visitId))) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'speak', $visitId))) ?>">
  <?php if (CHAT_WHISPER_MODE === 1): ?>
    <div class="chat-tools">
      <label for="recipient">宛先</label>
      <select id="recipient" name="recipient_id">
        <option value="0">全員に発言</option>
        <?php foreach ($recipients as $person): ?>
          <option value="<?= h($person['character_id']) ?>">ささやき　<?= h($person['full_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="button" id="update-recipients" data-url="../api/update_whisper_list.php<?= h($query) ?>"
              data-token="<?= h(Csrf::token(RoomEntry::token($context, 'recipients', $visitId))) ?>">宛先更新</button>
    </div>
  <?php endif; ?>
  <label>発言 <small>3,000文字まで・Ctrl／Command＋Enterで送信</small><textarea name="message" id="id-message" rows="3" maxlength="3000"></textarea></label>
  <?php Template::render('templates/parts/html_help'); ?>
  <label class="chat-detail">備考 <input name="memo" maxlength="200" value="<?= h($entry['memo']) ?>"></label>
  <input type="hidden" id="id-backup-mes">
  <div>
    <button type="submit">発言</button>
    <button type="button" id="restore-message">発言復元</button>
  </div>
  <p id="id-result-mes" role="alert"></p>
</form>
<div class="chat-tools">
  <form class="chat-detail" id="color-form" action="../api/set_color.php<?= h($query) ?>" method="post">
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
  <label class="chat-detail"><input type="checkbox" id="bell" checked
    data-sound="<?= h(assetUrl(siteUrl('assets/sound/' . rawurlencode(CHAT_SOUND_FILE)))) ?>"> ベル通知</label>
  <?php if ($canView): ?><a href="../download/download_current_log.php<?= h($query) ?>">現行ログDL</a><?php endif; ?>
  <a href="<?= h($context->visitUrl('edit_list', $entry)) ?>" target="_blank" rel="noopener">発言編集</a>
  <button type="button" id="display-mode" aria-pressed="false">簡易表示</button>
  <button type="button" id="refresh-logs">ログ更新</button>
</div>
<form class="exit-form" method="post" action="<?= h($context->visitUrl('room_exit', $entry)) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'exit', $visitId))) ?>">
  <select name="announce" aria-label="退室メッセージ">
    <option value="1">退室メッセージを表示する</option>
    <option value="0">退室メッセージを表示しない</option>
  </select>
  <button type="submit">退室する</button>
</form>
<script src="<?= h(assetUrl(siteUrl('assets/js/color.js'))) ?>"></script>
