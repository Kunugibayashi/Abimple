<?php
/** @var string $message */
/** @var array|null $record */
/** @var string $action */
?>
<section class="panel">
  <h1>ログ削除</h1>
  <?php if ($message !== ''): ?>
    <p><?= h($message) ?></p>
  <?php else: ?>
    <p>id <?= h($record['id']) ?>　<?= h($record['file_name']) ?> を削除しますか？</p>
    <p class="note">削除を実行するとログファイルと一覧の表示情報が削除されます。<br>
      「ファイル無し」の場合は表示情報のみ削除されます。削除されたファイルと表示情報は復元できません。</p>
    <form method="post">
      <input type="hidden" name="token" value="<?= h(Csrf::token($action)) ?>">
      <button type="submit">はい</button>
    </form>
  <?php endif; ?>
  <a href="<?= h(ListNavigation::getUrl('archive')) ?>">一覧に戻る</a>
</section>
