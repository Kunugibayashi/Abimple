<section class="panel intro">
  <h1><?= h(SITE_TITLE) ?> へようこそ</h1>
  <?php if ($user): ?>
    <p><?= h($user['user_name']) ?> さん、ログイン中です。</p>
    <div class="actions">
      <a class="button" href="<?= h(siteUrl('characters/src/signup.php')) ?>">名簿登録</a>
      <a href="<?= h(siteUrl('characters/src/my_list.php')) ?>">自分の名簿一覧</a>
    </div>
  <?php else: ?>
    <p>初めての方はユーザー登録を行ってください。登録済みの方はログインしてご利用ください。</p>
    <div class="actions">
      <a class="button" href="<?= h(siteUrl('users/src/signup.php')) ?>">ユーザー登録</a>
      <a href="<?= h(siteUrl('users/src/login.php')) ?>">ログイン</a>
    </div>
  <?php endif; ?>
</section>
<section class="panel information-latest" aria-labelledby="information-heading">
  <h2 id="information-heading">お知らせ</h2>
  <div id="information-contents" data-url="<?= h(siteUrl('information/src/news.php')) ?>" aria-live="polite"></div>
  <a href="<?= h(siteUrl('information/src/list.php')) ?>">お知らせ一覧</a>
</section>
<script defer src="<?= h(assetUrl(siteUrl('information/js/news.js'))) ?>"></script>
<section class="panel latest" aria-labelledby="characters-heading">
  <h2 id="characters-heading">名簿</h2>
  <div id="id-characters-contents" data-news-url="<?= h(siteUrl('characters/src/news.php')) ?>" aria-live="polite"></div>
  <a href="<?= h(siteUrl('characters/src/list.php')) ?>">名簿一覧</a>
</section>
<?php if (SITE_LETTER_OPEN === 1): ?>
  <section class="panel letter-latest">
    <h2>公開私書</h2>
    <div id="id-letters-contents" data-letter-news="<?= h(siteUrl('letters/src/public_news.php')) ?>" aria-live="polite"></div>
    <a href="<?= h(siteUrl('letters/src/public_list.php')) ?>">公開私書箱</a>
  </section>
<?php endif; ?>
<?php if (Letter::isEnabled() && $user): ?>
  <section class="panel letter-latest">
    <h2>あなた宛の私書</h2>
    <div id="id-myletters-contents" data-letter-news="<?= h(siteUrl('letters/src/my_news.php')) ?>" aria-live="polite"></div>
    <a href="<?= h(siteUrl('letters/src/inbox_my_list.php')) ?>">受信箱</a>
  </section>
<?php endif; ?>
<?php if (SITE_LETTER_OPEN === 1 || (Letter::isEnabled() && $user)): ?>
  <script defer src="<?= h(assetUrl(siteUrl('letters/js/news.js'))) ?>"></script>
<?php endif; ?>
<section class="panel latest" aria-labelledby="rooms-heading">
  <h2 id="rooms-heading">ルーム一覧</h2>
  <div id="id-chatroom-contents" data-news-url="<?= h(siteUrl('chat_rooms/src/news.php')) ?>" aria-live="polite"></div>
  <a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>">チャットルーム一覧</a>
</section>
<script defer src="<?= h(assetUrl(siteUrl('js/news.js'))) ?>"></script>
