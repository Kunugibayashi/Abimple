<?php
/** @var array[] $rooms */
if (!$rooms): ?>
  <p class="room-list-empty">掲載中のルームはありません。</p>
<?php else: ?>
  <ul class="room-list">
    <?php foreach ($rooms as $room): ?>
      <li data-room-id="<?= (int) $room['id'] ?>">
        <div class="room-links">
          <a href="<?= h($room['url']) ?>"><?= [0 => '', 1 => '【秘匿】', 2 => '【KEYWORD】'][$room['secret_type']] ?><?= h($room['title']) ?></a>（<a href="<?= h($room['url']) ?>" target="_blank" rel="noopener">別窓表示</a>）
        </div>
        <?php if ($room['secret_type'] !== 1): ?>
          <div class="room-participants participant-list"><strong>参加者：</strong><?php if ($room['secret_type'] === 2): ?>
            <?php if (!$room['participants']): ?>なし<?php endif; ?>
            <?php foreach ($room['participants'] as $marker): ?>
              <span class="keyword-member" style="color:<?= h($room['color']) ?>;background-color:<?= h($room['background_color']) ?>"><?= h($marker) ?></span>
            <?php endforeach; ?>
          <?php else: ?>
            <?php Template::render('chat_rooms/templates/parts/participants', ['participants' => $room['participants'], 'link' => false, 'separator' => '']); ?>
          <?php endif; ?>
          </div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
