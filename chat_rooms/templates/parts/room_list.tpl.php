<?php
/** @var array[] $rooms */
if (!$rooms): ?>
  <p>掲載中のルームはありません。</p>
<?php else: ?>
  <ul class="room-list">
    <?php foreach ($rooms as $room): ?>
      <li>
        <div class="room-links">
          <span class="room-type"><?= [0 => '公開', 1 => '秘匿', 2 => 'KEYWORD'][$room['secret_type']] ?></span>
          <a href="<?= h($room['url']) ?>"><?= h($room['title']) ?></a>
          <a class="separate-window" href="<?= h($room['url']) ?>" target="_blank" rel="noopener">別窓表示</a>
        </div>
        <?php if ($room['secret_type'] !== 1): ?>
          <div class="room-participants">参加者　<?php if ($room['secret_type'] === 2): ?>
            <?php if (!$room['participants']): ?>なし<?php endif; ?>
            <?php foreach ($room['participants'] as $marker): ?>
              <span class="keyword-member" style="color:<?= h($room['color']) ?>;background-color:<?= h($room['background_color']) ?>"><?= h($marker) ?></span>
            <?php endforeach; ?>
          <?php else: ?>
            <?php Template::render('chat_rooms/templates/parts/participants', ['participants' => $room['participants'], 'link' => false]); ?>
          <?php endif; ?>
          </div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
