<?php
/** @var array|null $user */
?>
<section class="panel">
  <h1>ログアウト</h1>
  <?php if ($user): ?>
    <p><?= h($user['user_name']) ?> さん、ログアウトしますか？</p>
    <form method="post" target="_top">
      <input type="hidden" name="token" value="<?= h(Csrf::token('logout')) ?>">
      <button type="submit">ログアウト</button>
    </form>
  <?php else: ?>
    <p>ログアウトしました。</p>
    <a class="button" target="_top" href="<?= h(siteUrl('')) ?>">サイトトップへ</a>
  <?php endif; ?>
</section>
