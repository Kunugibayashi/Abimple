<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var int|null $online */
/** @var array<int, array{full_name: string, character_id?: int, color?: string, background_color?: string}> $participants */
/** @var array[] $logs */
/** @var bool $isAdmin */
/** @var list<array{label: string, url: string}|array{name: string, links: list<array{label: string, url: string}>}> $headerLinks */
/** @var list<array{html: string, css: array<string, string>, js: array<string, string>}> $extensions */
/** @var array<string, string>|null $extensionStyles */
?>
<!doctype html>
<html lang="ja">
<?php require $context->part('header'); ?>
<body class="room room-entrance">
  <main class="room-top">
    <div class="watch-controls" id="id-chat-controls">
      <nav class="room-links">
        <?php if ($headerLinks): ?>
          <div class="extension-header-links">
            <?php foreach ($headerLinks as $header): ?>
              <?php if (isset($header['links'])): ?>
                <?php
                $guideLinks = [];
                foreach ($header['links'] as $link) {
                  $guideLinks[] = sprintf('<a href="%s">%s</a>', h($link['url']), h($link['label']));
                }
                ?>
                <span class="extension-header-group"><?= h($header['name']) ?>【<?= implode('｜', $guideLinks) ?>】</span>
              <?php else: ?>
                <a href="<?= h($header['url']) ?>"><?= h($header['label']) ?></a>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (CHAT_ROOM_SHOW_ONLINE === 1): ?>
          <span id="id-viewers"<?= $online === null ? ' hidden' : '' ?>>閲覧者：<span id="id-onlinecount"><?= h($online) ?></span>人</span>
        <?php endif; ?>
        <?php if ($settings['allow_free_settings']): ?><a href="<?= h($context->url('room_setting')) ?>">ルーム設定変更</a><?php endif; ?>
        <?php if ($isAdmin): ?><a href="<?= h($context->url('admin')) ?>">管理画面</a><?php endif; ?>
        <a href="<?= h(siteUrl('chat_rooms/src/entrance.php')) ?>">ルーム一覧へ</a>
      </nav>
      <div class="entrance-info">
        <header class="room-title">
          <h1><?= h($settings['title']) ?></h1>
          <?php foreach ($extensions as $panel): ?>
            <div class="extension-top-panel"><?= $panel['html'] ?></div>
          <?php endforeach; ?>
        </header>
        <div class="entrance-details">
          <p class="room-guide"><?= nl2br(h($settings['guide'])) ?></p>
          <a class="room-button" href="<?= h($context->url('room_enter')) ?>">入室キャラクター選択</a>
        </div>
      </div>
    </div>
    <?php
    $top = [$settings, $participants, $logs, $online];
    $viewersInMenu = true;
    require $context->part('watch');
    ?>
  </main>
  <?php foreach ($extensions as $panel): ?>
    <?php foreach ($panel['js'] as $url => $file): ?>
      <script src="<?= h(assetUrl($url)) ?>"></script>
    <?php endforeach; ?>
  <?php endforeach; ?>
</body>
</html>
