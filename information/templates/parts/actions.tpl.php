<?php
/** @var array $post */
?>
<a class="button" href="edit.php?id=<?= h($post['id']) ?>">編集</a>
<a class="button warning" href="delete.php?id=<?= h($post['id']) ?>">削除</a>
