<?php
/** @var array|null $account */
/** @var string $tokenName */
/** @var string $back */
/** @var bool $isAdmin */
/** @var string[] $errors */
/** @var string $success */
?>
<section class="panel">
  <h1>ユーザー削除確認</h1>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($account && $success === '' && !$errors): ?>
    <p><strong><?= h($account['id']) ?>：<?= h($account['user_name']) ?></strong> を削除しますか？</p>
    <p>このユーザーが登録した名簿と画像、サーバーにある出力済みの名簿HTMLも削除されます。削除したデータは復元できません。</p>
    <p>私書やチャットルームのログ、ログ倉庫の記録は残ります。削除後は管理ユーザーだけがこれらの記録を管理できます。</p>
    <form method="post" class="actions">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <button type="submit" class="delete-account">削除する</button>
      <a href="<?= h($back) ?>">取り消す</a>
    </form>
  <?php else: ?>
    <nav class="actions">
      <?php if ($isAdmin): ?><a href="<?= h($back) ?>">一覧に戻る</a><?php endif; ?>
      <a class="button" href="<?= h(siteUrl('index.php')) ?>" target="_top">サイトトップへ</a>
    </nav>
  <?php endif; ?>
</section>
