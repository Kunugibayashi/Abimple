<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var array[]|null $extensions */
$styles = ['base'];
foreach (['top', 'log'] as $type) {
  $theme = $settings[$type . '_theme'];
  $styles[] = 'themes/' . $type . '/' . (in_array($theme, Room::themes($context, $type), true) ? $theme : 'default');
}
array_push($styles, 'room', 'chat_log', 'responsive', 'custom');
$image = $settings['background_image'];
if ($image !== '' && !str_starts_with($image, '/') && !str_starts_with($image, 'https://')) {
  $image = $context->asset(preg_replace('~^(?:\.\.?/)?images/~', 'images/', $image));
}
?>
<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="<?= h(assetUrl(siteUrl('favicon.ico'))) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow,noarchive">
  <title><?= h($settings['title']) ?></title>
  <link rel="stylesheet" href="<?= h(assetUrl(siteUrl('css/base.css'))) ?>">
  <style>:root { --chat-color: <?= h($settings['color']) ?>; --chat-background-color: <?= h($settings['background_color']) ?>;
    --chat-background-image: <?= $settings['background_image'] === '' ? 'none' : 'url(' . json_encode($image, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ')' ?>;
  }</style>
  <?php foreach ($styles as $style): ?>
    <?php if ($style === 'room'): ?>
      <?php foreach ($extensions ?? [] as $item): ?>
        <?php foreach ($item['css'] as $url => $file): ?>
          <link rel="stylesheet" href="<?= h(assetUrl($url)) ?>">
        <?php endforeach; ?>
      <?php endforeach; ?>
    <?php endif; ?>
    <link rel="stylesheet" href="<?= h(assetUrl($context->asset('css/' . $style . '.css'))) ?>">
  <?php endforeach; ?>
  <?php if ($settings['room_css'] !== ''): ?>
    <style><?= str_replace('<', '\\3c ', $settings['room_css']) ?></style>
  <?php endif; ?>
  <script defer src="<?= h(assetUrl(siteUrl('js/form.js'))) ?>"></script>
</head>
