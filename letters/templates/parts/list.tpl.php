<?php
/** @var array[] $letters */
/** @var string $box */
if (!$letters): ?>
  <p>データがありません。</p>
<?php else: ?>
  <?php $showStatus = $box === 'outbox'; ?>
  <table class="record-list letter-list" data-box="<?= h($box) ?>">
    <thead><tr>
      <th scope="col">タイトル</th><th scope="col">宛先</th><th scope="col">差出人</th><th scope="col">送信日時</th>
      <?php if ($showStatus): ?><th scope="col">状態</th><?php endif; ?>
    </tr></thead>
    <tbody>
      <?php foreach ($letters as $letter): ?>
        <?php
        $url = $box === 'public'
          ? 'public_view.php?to_character_id=' . $letter['to_character_id']
          : $box . '_view.php?id=' . $letter['id'];
        ?>
        <tr>
          <td data-label="タイトル"><a class="letter-title" href="<?= h($url) ?>"><?= h($letter['title']) ?></a></td>
          <td data-label="宛先"><?= h($letter['to_full_name']) ?></td>
          <td data-label="差出人"><?= h($letter['from_full_name']) ?></td>
          <td data-label="送信日時"><?php Template::render('letters/templates/parts/date', compact('letter')); ?></td>
          <?php if ($showStatus): ?><td data-label="状態"><strong><?= h($letter['status'] ?? '') ?></strong></td><?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
