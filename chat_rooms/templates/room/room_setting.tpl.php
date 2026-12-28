<?php
/** @var bool $isAdmin */
/** @var RoomContext $context */
/** @var array $settings */
/** @var array|null $top */
/** @var array $values */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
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
    <div class="watch-controls setting-controls" id="id-chat-controls">
      <h1>自由設定項目変更</h1>
      <p>タイトルとルーム説明が変更できます。入室者がいる場合は変更できません。</p>
      <?php if ($isAdmin): ?><p class="admin-notice"><strong>管理ユーザーでログインしています。</strong></p><?php endif; ?>
      <?php Template::render('templates/parts/messages', compact('success', 'errors')); ?>
      <form method="post" class="entry-form">
        <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
        <label>ルームタイトル<span class="required">必須</span><input type="text" name="title" value="<?= h($values['title']) ?>" maxlength="100" required><small>最大100文字</small></label>
        <label>ルーム説明<span class="required">必須</span><textarea name="guide" rows="3" maxlength="2000" required><?= h($values['guide']) ?></textarea><small>最大2000文字</small></label>
        <button type="submit">更新</button>
      </form>
      <div class="page-back-wrap">
        <a class="button" href="<?= h($context->url('room_top')) ?>">トップに戻る</a>
      </div>
    </div>
    <?php require $context->part('watch'); ?>
  </main>
</body>
</html>
