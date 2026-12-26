<?php
/** @var int $page */
/** @var int $pageCount */
/** @var int|null $total */
if (!empty($total)): ?>
  <p class="page-summary">合計 <?= h($total) ?> 件　<?= h($page) ?> / <?= h($pageCount) ?> ページを表示</p>
<?php endif; ?>
<?php if ($pageCount > 1): ?>
  <nav class="pagination" aria-label="ページ送り">
    <?php if ($page > 1): ?><a href="?page=1">最初へ</a><a href="?page=<?= h($page - 1) ?>">前へ</a><?php else: ?><span>最初へ</span><span>前へ</span><?php endif; ?>
    <?php for ($number = max(1, $page - PAGING_LINK_COUNT); $number <= min($pageCount, $page + PAGING_LINK_COUNT); $number++): ?>
      <?php if ($number === $page): ?>
        <strong aria-current="page"><?= h($number) ?></strong>
      <?php else: ?>
        <a href="?page=<?= h($number) ?>"><?= h($number) ?></a>
      <?php endif; ?>
    <?php endfor; ?>
    <?php if ($page < $pageCount): ?><a href="?page=<?= h($page + 1) ?>">次へ</a><a href="?page=<?= h($pageCount) ?>">最後へ</a><?php else: ?><span>次へ</span><span>最後へ</span><?php endif; ?>
  </nav>
<?php endif; ?>
