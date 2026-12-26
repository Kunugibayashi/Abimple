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
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><?php if ($isDelete): ?><br>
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
    <?php
    $replyUrl = !$isDelete && $canReply
      ? 'send.php?to_character_id=' . (int) $letter['from_character_id']
        . '&from_character_id=' . (int) $letter['to_character_id'] . '&from=inbox'
      : null;
    $deleteUrl = $isDelete ? null : $box . '_delete.php?id=' . (int) $letter['id'];
    Template::render('letters/templates/parts/message', compact('letter', 'replyUrl', 'deleteUrl'));
    ?>
  <?php endif; ?>
  <div class="page-back-wrap">
    <?php if ($isInbox && $isDelete && ($_GET['from'] ?? '') === 'public_list'): ?>
      <a class="button" href="<?= h(ListNavigation::getUrl('letters')) ?>">一覧に戻る</a>
    <?php else: ?>
      <a class="button" href="<?= h($box) ?>_my_list.php">一覧に戻る</a>
    <?php endif; ?>
  </div>
</section>
