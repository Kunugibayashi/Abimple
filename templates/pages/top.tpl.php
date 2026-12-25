<?php
/** @var array|null $user */
?>
<section class="panel information-latest" aria-labelledby="id-information-heading">
  <h2 id="id-information-heading"><a href="<?= h(siteUrl('information/src/list.php')) ?>" title="お知らせ一覧">お知らせ</a></h2>
  <div id="id-information-contents" data-url="<?= h(siteUrl('information/src/news.php')) ?>" aria-live="polite"></div>
</section>
<script defer src="<?= h(assetUrl(siteUrl('information/js/news.js'))) ?>"></script>
<section class="panel latest" aria-labelledby="id-characters-heading">
  <h2 id="id-characters-heading"><a href="<?= h(siteUrl('characters/src/list.php')) ?>" title="名簿一覧">名簿</a></h2>
  <div id="id-characters-contents" data-news-url="<?= h(siteUrl('characters/src/news.php')) ?>" aria-live="polite"></div>
</section>
<?php if (SITE_LETTER_OPEN === 1): ?>
  <section class="panel letter-latest">
    <h2><a href="<?= h(siteUrl('letters/src/public_list.php')) ?>" title="公開私書箱">公開私書</a></h2>
    <div id="id-letters-contents" data-letter-news="<?= h(siteUrl('letters/src/public_news.php')) ?>" aria-live="polite"></div>
  </section>
<?php endif; ?>
<?php if (Letter::isEnabled() && $user): ?>
  <section class="panel letter-latest">
    <h2><a href="<?= h(siteUrl('letters/src/inbox_my_list.php')) ?>" title="受信箱">あなた宛の私書</a></h2>
    <div id="id-myletters-contents" data-letter-news="<?= h(siteUrl('letters/src/my_news.php')) ?>" aria-live="polite"></div>
  </section>
<?php endif; ?>
<?php if (SITE_LETTER_OPEN === 1 || (Letter::isEnabled() && $user)): ?>
  <script defer src="<?= h(assetUrl(siteUrl('letters/js/news.js'))) ?>"></script>
<?php endif; ?>
<section class="panel latest" aria-labelledby="id-rooms-heading">
  <h2 id="id-rooms-heading"><a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>" title="チャットルーム一覧">ルーム一覧</a></h2>
  <div id="id-chatroom-contents" data-news-url="<?= h(siteUrl('chat_rooms/src/news.php')) ?>" aria-live="polite"></div>
</section>
<script defer src="<?= h(assetUrl(siteUrl('js/news.js'))) ?>"></script>
