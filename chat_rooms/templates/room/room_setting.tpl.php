<?php
/** @var bool $isAdmin */
/** @var RoomContext $context */
/** @var array $settings */
/** @var array|null $top */
/** @var array $values */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
?>
<!doctype html>
<html lang="ja">
<?php require $context->part('header'); ?>
<body class="room">
  <main class="room-top">
    <div class="watch-controls">
      <h1>自由設定項目変更</h1>
      <?php if ($isAdmin): ?><p>管理ユーザーでログインしています。</p><?php endif; ?>
      <p>空室のときだけ、タイトルと説明を変更できます。</p>
      <?php Template::render('templates/parts/messages', compact('success', 'errors')); ?>
      <form method="post" class="entry-form">
        <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
        <label>ルームタイトル <input type="text" name="title" value="<?= h($values['title']) ?>" maxlength="100" required><small>最大100文字</small></label>
        <label>ルーム説明 <textarea name="guide" rows="6" maxlength="2000" required><?= h($values['guide']) ?></textarea><small>最大2000文字</small></label>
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
