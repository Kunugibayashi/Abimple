<?php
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
  <h1><?= h($heading) ?><?= $isDelete ? 'から削除' : '' ?></h1>
  <?php if ($success !== ''): ?>
    <p class="success" role="status"><?= h($success) ?></p>
  <?php else: ?>
    <?php Template::render('letters/templates/parts/message', compact('letter')); ?>
    <?php if ($isDelete): ?>
      <p class="note">
        <?php if ($isInbox): ?>受信箱から削除すると、公開受信箱の私書も削除されます。<br><?php endif; ?>
        削除されたデータは復元できません。
      </p>
      <form method="post">
        <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
        <p>この私書を削除しますか？　相手の<?= $isInbox ? '送信箱' : '受信箱' ?>には残ります。</p>
        <button type="submit">はい</button>
      </form>
    <?php else: ?>
      <div class="actions">
        <?php if ($canReply): ?>
          <a class="button" href="send.php?to_character_id=<?= h($letter['from_character_id']) ?>&amp;from_character_id=<?= h($letter['to_character_id']) ?>&amp;from=inbox">返信</a>
        <?php endif; ?>
        <a href="<?= h($box) ?>_delete.php?id=<?= h($letter['id']) ?>">削除</a>
      </div>
    <?php endif; ?>
  <?php endif; ?>
  <div class="actions">
    <?php if ($isInbox && $isDelete && ($_GET['from'] ?? '') === 'public_list'): ?>
      <a href="<?= h(ListNavigation::getUrl('letters')) ?>">公開私書一覧に戻る</a>
    <?php else: ?>
      <a href="<?= h($box) ?>_my_list.php"><?= h($heading) ?>に戻る</a>
    <?php endif; ?>
  </div>
</section>
