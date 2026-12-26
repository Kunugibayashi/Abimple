<?php
/** @var string $title */
/** @var array|null $user */
/** @var bool $register */
/** @var bool $canRegister */
/** @var string $action */
/** @var string $name */
/** @var string[] $errors */
/** @var string $success */
$showSiteTop = $user && !$canRegister;
?>
<section class="panel">
  <h1><?= h($title) ?></h1>
  <?php if (Administrator::isAdmin($user)): ?>
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong></p>
  <?php elseif ($showSiteTop): ?>
    <p><?= h($user['user_name']) ?> さんでログインしています。</p>
  <?php endif; ?>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($showSiteTop || $success !== ''): ?>
    <div class="page-back-wrap">
      <?php if ($showSiteTop): ?>
        <a class="button" target="_top" href="<?= h(siteUrl('')) ?>">サイトトップへ</a>
      <?php else: ?>
        <a class="button" href="<?= h(siteUrl('users/src/login.php')) ?>">ログイン画面へ</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <?php if ($register): ?>
      <p>サイトを利用する場合はユーザー登録をおこなってください。<br>
        <strong class="point">アカウント、パスワードは変更・再発行できません。</strong><br>
        忘れてしまうとログイン不可となります。ご注意ください。</p>
    <?php endif; ?>
    <form method="post" action="<?= h(siteUrl('users/src/' . $action . '.php')) ?>">
      <input type="hidden" name="token" value="<?= h(Csrf::token($action)) ?>">
      <label>ユーザー名<span class="required">必須</span>
        <input name="user_name" autocomplete="username" value="<?= h($name) ?>" maxlength="20" autocapitalize="none">
        <?php if ($register): ?><small>半角英数字 4 文字以上 20 文字まで</small><?php endif; ?>
      </label>
      <label>パスワード<span class="required">必須</span>
        <input name="password" type="password" maxlength="20" autocomplete="<?= $register ? 'new' : 'current' ?>-password">
        <?php if ($register): ?><small>4 文字以上 20 文字まで</small><?php endif; ?>
      </label>
      <?php if ($register): ?>
        <label>パスワード確認<span class="required">必須</span>
          <input name="password_confirmation" type="password" maxlength="20" autocomplete="new-password">
        </label>
      <?php endif; ?>
      <div class="actions">
        <button type="submit"><?= $register ? '新規登録' : 'ログイン' ?></button>
        <a class="button" href="<?= h(siteUrl($register ? 'users/src/login.php' : 'users/src/signup.php')) ?>">
          <?= $register ? 'ログイン画面へ' : 'ユーザー登録へ' ?>
        </a>
      </div>
    </form>
  <?php endif; ?>
</section>
