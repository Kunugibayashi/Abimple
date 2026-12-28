<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var array $top */
/** @var string[] $here */
/** @var string[] $elsewhere */
/** @var array|null $user */
/** @var array[] $characters */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var array<string, string>|null $extensionStyles */
?>
<!doctype html>
<html lang="ja">
<?php require $context->part('header'); ?>
<body class="room">
  <main class="room-top">
    <?php $viewersInMenu = $top && CHAT_ROOM_SHOW_ONLINE === 1; ?>
    <?php if ($viewersInMenu): ?>
      <div class="room-links" id="id-viewers"<?= $top[3] === null ? ' hidden' : '' ?>>閲覧者：<span id="id-onlinecount"><?= h($top[3]) ?></span>人</div>
    <?php endif; ?>
    <div class="watch-controls enter-controls" id="id-chat-controls">
      <h1>入室キャラクター選択</h1>
      <?php Template::render('templates/parts/messages', ['errors' => $errors, 'success' => '']); ?>
      <div class="entry-columns">
        <div class="entry-notes">
          <p>同じブラウザで複数の入室画面を開いた場合は、同じキャラクターでの重複入室にご注意ください。エラーとなった場合は画面を更新するか、前のページに戻ってください。</p>
          <?php if ($here): ?>
            <p>すでに『<?= h(implode('』『', $here)) ?>』で入室しています。<br>
              入室ナレーションを表示させたくない場合は、同じキャラクターを選んで入室してください。</p>
          <?php endif; ?>
          <?php if ($elsewhere): ?>
            <p>他ルームに『<?= h(implode('』『', $elsewhere)) ?>』で入室しています。<br>このキャラクターで入室することはできません。</p>
          <?php endif; ?>
        </div>
        <?php if (!$user): ?>
          <p>入室する場合はログインし、名簿登録をしてください。</p>
        <?php elseif (!$characters): ?>
          <p>入室には名簿登録が必要です。<a href="<?= h(siteUrl('characters/src/signup.php')) ?>">名簿登録へ</a></p>
        <?php else: ?>
          <form method="post" class="entry-form">
            <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
            <label>キャラクター
              <select name="character_id">
                <?php foreach ($characters as $character): ?>
                  <option value="<?= h($character['id']) ?>" data-color="<?= h($character['color']) ?>"
                    data-background="<?= h($character['background_color']) ?>"><?= h($character['full_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <div class="entry-colors">
              <label>文字色 <?php Template::render('templates/parts/color', [
                'name' => 'color', 'value' => $characters[0]['color'], 'label' => '文字色',
              ]); ?></label>
              <label>背景色 <?php Template::render('templates/parts/color', [
                'name' => 'background_color', 'value' => $characters[0]['background_color'], 'label' => '背景色',
              ]); ?></label>
            </div>
            <label>備考<input type="text" name="memo" maxlength="200"></label>
            <label>入室メッセージ
              <select name="announce">
                <option value="1">入室メッセージを表示する</option>
                <option value="0">入室メッセージを表示しない</option>
              </select>
            </label>
            <button type="submit">入室</button>
          </form>
          <script src="<?= h(assetUrl(siteUrl('assets/js/color.js'))) ?>"></script>
          <script src="<?= h(assetUrl(siteUrl('chat_rooms/js/room.js'))) ?>"></script>
        <?php endif; ?>
      </div>
      <div class="page-back-wrap">
        <a class="button" href="<?= h($context->url('room_top')) ?>">トップに戻る</a>
      </div>
    </div>
    <?php require $context->part('watch'); ?>
  </main>
</body>
</html>
