<?php
/** @var string[] $errors */
?>
<section class="panel site-access">
  <h1><?= h(SITE_TITLE) ?></h1>
  <form method="post" action="<?= h(siteUrl('index.php')) ?>" target="_top">
    <input type="hidden" name="token" value="<?= h(Csrf::token('site_access')) ?>">
    <p>サイトに入るには、入場キーワードを入力してください。</p>
    <?php Template::render('templates/parts/messages', ['errors' => $errors, 'success' => '']); ?>
    <label>サイト入場キーワード
      <input type="password" name="site_keyword" autocomplete="off" required>
    </label>
    <button type="submit">入る</button>
  </form>
</section>
