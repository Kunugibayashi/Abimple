<?php
/** @var array $room */
/** @var array|null $settings */

// 記号の意味はマウスを合わせたときと、画面読み上げ時にも伝える。
$showMark = static function (bool $enabled, string $yes, string $no): void {
  $description = $enabled ? $yes : $no;
  ?>
  <span class="room-summary-mark <?= $enabled ? 'is-enabled' : 'is-disabled' ?>"
        title="<?= h($description) ?>" aria-hidden="true"><?= $enabled ? '〇' : '×' ?></span>
  <span class="visually-hidden"><?= h($description) ?></span>
  <?php
};
?>
<article class="room-summary">
  <header>
    <h3><?= h($settings['title'] ?? $room['room_directory']) ?>
      <?php if ($settings): ?><span><?= h($room['room_directory']) ?></span><?php endif; ?>
    </h3>
    <?php if ($room['state'] === 'active'): ?>
      <div class="room-summary-links">
        <a class="button" href="<?= h(RoomContext::endpoint((int) $room['id'], 'room_top')) ?>">トップへ</a>
        <a class="button" href="<?= h(RoomContext::endpoint((int) $room['id'], 'admin')) ?>">管理画面へ</a>
      </div>
    <?php endif; ?>
  </header>
  <?php if (!$settings): ?>
    <p><?= match ($room['state']) {
      'creating' => '作成未完了',
      'deleting' => '削除未完了',
      default => '設定を取得できませんでした。',
    } ?></p>
  <?php else: ?>
    <dl class="room-summary-fields">
      <div>
        <dt>公開区分</dt>
        <dd><?= h(Room::VISIBILITY_NAMES[$settings['secret_type']] ?? '不明') ?></dd>
      </div>
      <div class="room-summary-flag">
        <dt>自由設定</dt>
        <dd><?php $showMark((bool) $settings['allow_free_settings'], '許可する', '許可しない'); ?></dd>
      </div>
      <?php foreach (['auto_exit_minutes' => '自動退室', 'reply_warning_minutes' => '発言警告'] as $key => $label): ?>
        <?php $minutes = (int) $settings[$key]; ?>
        <div>
          <dt><?= h($label) ?></dt>
          <dd><span class="room-summary-state <?= $minutes ? 'is-enabled' : 'is-disabled' ?>"><?= $minutes ? $minutes . '分' : '無効' ?></span></dd>
        </div>
      <?php endforeach; ?>
      <?php foreach (['top' => 'トップ用テーマ', 'log' => 'ログ用テーマ'] as $type => $label): ?>
        <?php $theme = $settings[$type . '_theme']; ?>
        <div><dt><?= h($label) ?></dt><dd><?= h(Room::THEME_NAMES[$type][$theme] ?? $theme) ?></dd></div>
      <?php endforeach; ?>
      <?php foreach (['color' => '文字色', 'background_color' => '背景色'] as $key => $label): ?>
        <?php $color = $settings[$key]; ?>
        <div>
          <dt><?= h($label) ?></dt>
          <dd>
            <?php if (preg_match('/^#[0-9a-f]{6}$/iD', $color)): ?>
              <span class="room-color-sample" style="background-color:<?= h($color) ?>"></span>
            <?php endif; ?>
            <?= h($color) ?>
          </dd>
        </div>
      <?php endforeach; ?>
      <?php foreach (['has_background_image' => '背景画像', 'has_room_css' => '追加CSS'] as $key => $label): ?>
        <div class="room-summary-flag">
          <dt><?= h($label) ?></dt>
          <dd><?php $showMark((bool) $settings[$key], '設定あり', '設定なし'); ?></dd>
        </div>
      <?php endforeach; ?>
      <div class="room-summary-extensions">
        <dt>拡張機能</dt>
        <dd><?= $settings['extensions'] ? h(implode('、', $settings['extensions'])) : 'なし' ?></dd>
      </div>
    </dl>
    <table class="room-summary-games" aria-label="おみくじ・山札">
      <thead>
        <tr><th scope="col">種類</th><th scope="col">ボタンの表示</th><th scope="col">結果の公開範囲</th><th scope="col">ボタン名</th></tr>
      </thead>
      <tbody>
        <?php foreach (Room::GAMES as $key => $label): ?>
          <tr>
            <th scope="row"><?= h($label) ?></th>
            <td><?php $showMark((bool) $settings[$key . '_enabled'], '表示する', '表示しない'); ?></td>
            <td><?= h(Room::GAME_RESULT_NAMES[$settings[$key . '_type']] ?? '不明') ?></td>
            <td><?= $settings[$key . '_name'] === '' ? '―' : h($settings[$key . '_name']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</article>
