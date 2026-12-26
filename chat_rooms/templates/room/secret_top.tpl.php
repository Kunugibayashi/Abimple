<?php
/** @var array $settings */
/** @var int $participantCount */
/** @var bool $canSet */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
?>
<!doctype html>
<html lang="ja">
<?php Template::render('templates/parts/head', ['title' => '入室キーワード確認']); ?>
<body>
  <main class="page">
    <section class="panel">
      <h1><?= $settings['secret_type'] === 1 ? '【秘匿】' : '【KEYWORD】' ?>入室キーワード確認</h1>
      <p><?= h($settings['title']) ?></p>
      <?php if ($settings['secret_type'] === 1): ?>
        <p>シークレット部屋では、空室のときに入室キーワードを設定できます。<br>
          全員が退室すると、<strong class="point">ログはすべて削除され、入室キーワードはリセットされます。</strong></p>
      <?php else: ?>
        <p>キーワードルームでは、空室のときに<strong class="point">管理ユーザーのみ</strong>入室キーワードを設定できます。<br>
          全員が退室してもログは残り、管理ユーザーが変更するまで同じ入室キーワードを使用できます。</p>
      <?php endif; ?>
      <p>現在の入室者　<?= h($participantCount) ?>人</p>
      <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
      <form method="post">
        <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
        <label>入室キーワード<span class="required">必須</span> <small>4～20文字</small>
          <input type="password" name="keyword" maxlength="20" autocomplete="off">
        </label>
        <div class="actions keyword-actions">
          <button name="operation" value="verify">入室画面へ</button>
          <?php if ($canSet): ?><button name="operation" value="set">入室キーワードを設定</button><?php endif; ?>
        </div>
      </form>
      <p><a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>">ルーム一覧へ</a></p>
    </section>
  </main>
</body>
</html>
