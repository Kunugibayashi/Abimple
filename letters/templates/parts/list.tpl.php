<?php
/** @var array[] $letters */
/** @var string $box */
if (!$letters): ?>
  <p>データがありません。</p>
<?php else: ?>
  <?php $showStatus = $box === 'outbox'; ?>
  <div class="table-wrap">
    <table class="record-list letter-list" data-box="<?= h($box) ?>">
      <thead><tr>
        <?php if ($box !== 'public'): ?><th scope="col" class="cell-date">更新日</th><?php endif; ?>
        <?php if ($showStatus): ?><th scope="col" class="cell-status">ステータス</th><?php endif; ?>
        <th scope="col">宛先</th><th scope="col">差出人</th><th scope="col">タイトル</th>
        <?php if ($box === 'public'): ?><th scope="col" class="cell-date">更新日</th><?php endif; ?>
      </tr></thead>
      <tbody>
        <?php foreach ($letters as $letter): ?>
          <?php
          $url = $box === 'public'
            ? 'public_view.php?to_character_id=' . $letter['to_character_id']
            : $box . '_view.php?id=' . $letter['id'];
          ?>
          <tr>
            <?php if ($box !== 'public'): ?>
              <td><?php Template::render('letters/templates/parts/date', compact('letter')); ?></td>
            <?php endif; ?>
            <?php if ($showStatus): ?><td><?= h($letter['status'] ?? '') ?></td><?php endif; ?>
            <td><?= h($letter['to_full_name']) ?></td>
            <td><?= h($letter['from_full_name']) ?></td>
            <td><a class="letter-title" href="<?= h($url) ?>"><?= h($letter['title']) ?></a></td>
            <?php if ($box === 'public'): ?>
              <td><?php Template::render('letters/templates/parts/date', compact('letter')); ?></td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
