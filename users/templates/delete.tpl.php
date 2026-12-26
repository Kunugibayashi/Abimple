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
  <?php if ($isAdmin): ?>
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
      管理ユーザーは<strong class="point">管理者以外のすべてのユーザーの「削除」が可能</strong>です。</p>
  <?php endif; ?>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($account && $success === '' && !$errors): ?>
    <p><strong class="point"><?= h($account['id']) ?>：<?= h($account['user_name']) ?></strong> を削除します。</p>
    <p>以下を確認してください。</p>
    <p>削除を実行した場合、このユーザーで作成した名簿、画像、サーバーにある出力済みの名簿HTMLが同時に削除されます。<br>
      <strong class="point">削除されたデータは復元できません。</strong></p>
    <p>私書、チャットルーム、ログ保管庫のログは削除されません。<br>
      管理人以外に、このユーザーで作成したデータの<strong class="point">編集・削除ができなくなります。</strong></p>
    <p>よろしいですか？</p>
    <form method="post" class="confirmation">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <button type="submit" class="delete-account">はい</button>
    </form>
    <div class="page-back-wrap"><a class="button" href="<?= h($back) ?>"><?= $isAdmin ? '一覧に戻る' : '取り消す' ?></a></div>
  <?php else: ?>
    <nav class="page-back-wrap">
      <?php if ($isAdmin): ?><a class="button" href="<?= h($back) ?>">一覧に戻る</a><?php endif; ?>
      <a class="button" href="<?= h(siteUrl('index.php')) ?>" target="_top">サイトトップへ</a>
    </nav>
  <?php endif; ?>
</section>
