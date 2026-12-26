<?php
/** @var string $heading */
/** @var array[] $rows */
/** @var bool $isInbox */
/** @var string $messageFile */
Template::render('letters/templates/export/header', ['heading' => $isInbox ? '受信BOX' : '送信BOX']); ?>
<?php if (!$rows): ?>
  <p>データがありません。</p>
<?php else: ?>
  <div class="table-wrap">
    <table class="letter-list" data-box="<?= $isInbox ? 'inbox' : 'outbox' ?>">
      <thead>
        <tr>
          <th scope="col" class="cell-date">更新日</th>
          <?php if (!$isInbox): ?><th scope="col">ステータス</th><?php endif; ?>
          <th scope="col">宛先</th><th scope="col">差出人</th><th scope="col">タイトル</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $letter): ?>
          <tr id="id-item-<?= h($letter['id']) ?>">
            <td><?php Template::render('letters/templates/parts/date', compact('letter')); ?></td>
            <?php if (!$isInbox): ?><td><?= h($letter['status']) ?></td><?php endif; ?>
            <td><?= h($letter['to_full_name']) ?></td>
            <td><?= h($letter['from_full_name']) ?></td>
            <td><a href="<?= h($messageFile) ?>#id-letter-<?= h($letter['id']) ?>"><?= h($letter['title']) ?></a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php Template::render('letters/templates/export/footer'); ?>
