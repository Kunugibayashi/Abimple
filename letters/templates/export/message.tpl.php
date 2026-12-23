<?php Template::render('letters/templates/parts/message', compact('letter')); ?>
<a href="<?= h($indexFile) ?>#item-<?= h($letter['id']) ?>">一覧に戻る</a>
