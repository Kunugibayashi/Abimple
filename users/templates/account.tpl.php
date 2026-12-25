<?php
/** @var string $title */
/** @var array|null $user */
/** @var bool $register */
/** @var bool $canRegister */
/** @var string $action */
/** @var string $name */
/** @var string[] $errors */
/** @var string $success */
?>
<section class="panel">
  <h1><?= h($title) ?></h1>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($user && !$canRegister): ?>
    <p><?= h($user['user_name']) ?> さんでログインしています。</p>
    <a class="button" target="_top" href="<?= h(siteUrl('')) ?>">サイトトップへ</a>
  <?php elseif ($success !== ''): ?>
    <a class="button" href="<?= h(siteUrl('users/src/login.php')) ?>">ログイン画面へ</a>
  <?php else: ?>
    <?php if ($register): ?>
      <p>ユーザー名とパスワードは変更・再発行できません。忘れないように保管してください。</p>
    <?php endif; ?>
    <form method="post" action="<?= h(siteUrl('users/src/' . $action . '.php')) ?>">
      <input type="hidden" name="token" value="<?= h(Csrf::token($action)) ?>">
      <label>ユーザー名<span class="required">必須</span>
        <input name="user_name" autocomplete="username" value="<?= h($name) ?>" maxlength="20" autocapitalize="none">
        <small>半角英数字 4～20文字</small>
      </label>
      <label>パスワード<span class="required">必須</span>
        <input name="password" type="password" maxlength="20" autocomplete="<?= $register ? 'new' : 'current' ?>-password">
        <small>4～20文字</small>
      </label>
      <?php if ($register): ?>
        <label>パスワード確認<span class="required">必須</span>
          <input name="password_confirmation" type="password" maxlength="20" autocomplete="new-password">
        </label>
      <?php endif; ?>
      <div class="actions">
        <button type="submit"><?= $register ? '新規登録' : 'ログイン' ?></button>
        <a href="<?= h(siteUrl($register ? 'users/src/login.php' : 'users/src/signup.php')) ?>">
          <?= $register ? 'ログイン画面へ' : 'ユーザー登録へ' ?>
        </a>
      </div>
    </form>
  <?php endif; ?>
</section>
