<?php
/** @var bool $isAdmin */
/** @var string $heading */
/** @var array $letter */
/** @var string $box */
/** @var bool $isInbox */
/** @var bool $isDelete */
/** @var bool $canReply */
/** @var string $tokenName */
/** @var string $success */
?>
<section class="panel letters">
  <h1>私書詳細</h1>
  <?php if ($isAdmin): ?>
    <p>管理ユーザーでログインしています。<?php if ($isDelete): ?><br>
      管理ユーザーは<strong class="point">すべての私書の「削除」が可能</strong>です。<?php endif; ?></p>
  <?php endif; ?>
  <?php if ($success !== ''): ?>
    <p class="success" role="status"><?= h($success) ?></p>
  <?php else: ?>
    <?php if ($isDelete): ?>
      <p>以下の私書を削除します。</p>
      <p><?= $isInbox ? '削除を実行した場合、公開受信箱の私書も削除されます。相手の送信箱には残ります。' : '送信箱から削除しても、相手の受信箱から削除はされません。' ?><br>
        <strong class="point">削除されたデータは復元できません。</strong></p>
      <p>よろしいですか？</p>
      <form method="post" class="confirmation">
        <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
        <button type="submit" class="warning">はい</button>
      </form>
    <?php endif; ?>
    <?php Template::render('letters/templates/parts/message', compact('letter')); ?>
    <?php if (!$isDelete): ?>
      <div class="actions">
        <?php if ($canReply): ?>
          <a class="button" href="send.php?to_character_id=<?= h($letter['from_character_id']) ?>&amp;from_character_id=<?= h($letter['to_character_id']) ?>&amp;from=inbox">返信</a>
        <?php endif; ?>
        <a class="button warning" href="<?= h($box) ?>_delete.php?id=<?= h($letter['id']) ?>">削除</a>
      </div>
    <?php endif; ?>
  <?php endif; ?>
  <div class="page-back-wrap">
    <?php if ($isInbox && $isDelete && ($_GET['from'] ?? '') === 'public_list'): ?>
      <a class="button" href="<?= h(ListNavigation::getUrl('letters')) ?>">一覧に戻る</a>
    <?php else: ?>
      <a class="button" href="<?= h($box) ?>_my_list.php">一覧に戻る</a>
    <?php endif; ?>
  </div>
</section>
