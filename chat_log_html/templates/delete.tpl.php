<?php
/** @var string $message */
/** @var array|null $record */
/** @var string $action */
?>
<section class="panel">
  <h1>ログ削除確認</h1>
  <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>
    管理ユーザーは<strong class="point">ログの「削除」のみが可能</strong>です。<br>
    出力されたログファイルは chat_log_html/files/ 配下に保存されます。</p>
  <?php if ($message === LogWarehouse::NOT_FOUND_MESSAGE): ?>
    <p><?= h($message) ?></p>
  <?php elseif ($message !== ''): ?>
    <p class="success" role="status"><?= h($message) ?></p>
  <?php else: ?>
    <p><strong class="point"><?= h($record['id']) ?>：<?= h($record['file_name']) ?></strong> を削除します。</p>
    <p>以下を確認してください。</p>
    <p>削除を実行した場合、ログファイルと一覧の表示情報が削除されます。<br>
      <strong class="point">削除されたファイルは復元できません。</strong></p>
    <p>「ファイル無し」が表示されているデータの場合、ログファイルは削除済みです。<br>
      表示情報のみ削除されます。<strong class="point">削除された表示情報は復元できません。</strong></p>
    <p>よろしいですか？</p>
    <form class="confirmation" method="post">
      <input type="hidden" name="token" value="<?= h(Csrf::token($action)) ?>">
      <button type="submit" class="warning">はい</button>
    </form>
  <?php endif; ?>
  <div class="page-back-wrap">
    <a class="button" href="<?= h(ListNavigation::getUrl('archive')) ?>">一覧に戻る</a>
  </div>
</section>
