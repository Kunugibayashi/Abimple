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
      <h1>入室キーワード確認</h1>
      <h2><?= $settings['secret_type'] === 1 ? '【秘匿】' : '【KEYWORD】' ?><?= h($settings['title']) ?></h2>
      <p><?= $settings['secret_type'] === 1 ? 'シークレット部屋では、空室のときにキーワードを設定できます。'
        : 'キーワードルームでは、空室のときに管理ユーザーだけがキーワードを設定できます。' ?></p>
      <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
      <p>現在の入室者　<?= h($participantCount) ?>人</p>
    <?php if ($settings['secret_type'] === 1): ?>
      <p>全員が退室すると、ログはすべて削除され、入室キーワードはリセットされます。</p>
    <?php else: ?>
      <p>全員が退室してもログは残り、管理者が変更するまで同じ入室キーワードを使用できます。</p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
        <label>入室キーワード <small>4～20文字</small>
          <input type="password" name="keyword" maxlength="20" autocomplete="off">
        </label>
        <div class="actions">
          <button name="operation" value="verify">確認する</button>
          <?php if ($canSet): ?><button name="operation" value="set">設定・変更する</button><?php endif; ?>
        </div>
      </form>
      <p><a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>">ルーム一覧へ</a></p>
    </section>
  </main>
</body>
</html>
