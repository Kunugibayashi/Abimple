<?php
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
<?php require __DIR__ . '/parts/header.tpl.php'; ?>
<body class="room">
  <main class="room-top">
    <div class="watch-controls">
      <h1><?php require __DIR__ . '/parts/guide.tpl.php'; ?>　ルーム設定変更</h1>
      <p>空室のときだけ、タイトルと説明を変更できます。</p>
      <?php Template::render('templates/parts/messages', compact('success', 'errors')); ?>
      <form method="post" class="entry-form">
        <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
        <label>ルームタイトル<input type="text" name="title" value="<?= h($values['title']) ?>" maxlength="100" required></label>
        <label>ルーム説明<textarea name="guide" rows="6" maxlength="2000" required><?= h($values['guide']) ?></textarea></label>
        <button type="submit">保存する</button>
      </form>
      <a href="<?= h($context->url('room_top')) ?>">ルームトップへ</a>
    </div>
    <?php require __DIR__ . '/parts/watch.tpl.php'; ?>
  </main>
</body>
</html>
