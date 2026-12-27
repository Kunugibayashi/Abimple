<?php
/** @var RoomContext $context */
/** @var array $entry */
/** @var string $query */
/** @var int $visitId */
?>
<form class="chat-colors" id="id-color-form" action="<?= h($context->url('set_color', 'api') . $query) ?>" method="post">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'color', $visitId))) ?>">
  <label>文字色 <?php Template::render('templates/parts/color', [
    'name' => 'color', 'value' => $entry['color'], 'label' => '文字色',
  ]); ?></label>
  <label>背景色 <?php Template::render('templates/parts/color', [
    'name' => 'background_color', 'value' => $entry['background_color'], 'label' => '背景色',
  ]); ?></label>
  <button type="submit">設定色変更</button>
</form>
<div class="chat-preferences">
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
<label class="chat-memo-field">
  備考
  <input name="memo" form="id-chat-form" maxlength="200" value="<?= h($entry['memo']) ?>">
  <small>最大 200 文字。</small>
</label>
<p class="menu-result" role="status"></p>
