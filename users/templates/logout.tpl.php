<?php
/** @var array|null $user */
?>
<section class="panel">
  <h1>ログアウト</h1>
  <?php if ($user): ?>
    <?php if (Administrator::isAdmin($user)): ?><p class="admin-notice"><strong>管理ユーザーでログインしています。</strong></p><?php endif; ?>
    <p><?= h($user['user_name']) ?>からログアウトします。よろしいですか？</p>
    <form class="confirmation" method="post" target="_top">
      <input type="hidden" name="token" value="<?= h(Csrf::token('logout')) ?>">
      <button type="submit" class="warning">はい</button>
    </form>
  <?php else: ?>
    <p>ログアウトしました。</p>
    <div class="page-back-wrap">
      <a class="button" target="_top" href="<?= h(siteUrl('')) ?>">サイトトップへ</a>
    </div>
  <?php endif; ?>
</section>
