<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var bool $confirmed */
/** @var string $tokenName */
?>
<section class="panel">
  <h1>ルーム内のログを全件削除</h1>
  <p>対象ルーム　<strong><?= h($settings['title']) ?></strong>（<?= h($context->directory) ?>）</p>
  <?php if ($confirmed): ?>
    <p class="success" role="status">ルーム内のログを全件削除しました。</p>
    <div class="page-back-wrap">
      <a class="button" href="<?= h($context->url('admin')) ?>">ルーム管理へ</a>
    </div>
  <?php else: ?>
    <p>ささやき・入退室文・未保存の会話を含むすべての発言を削除します。元に戻せません。</p>
    <p>保存済みの倉庫HTML、サイト全体の入退室履歴、ルーム設定とキーワードは残ります。</p>
    <form method="post" class="actions">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <button type="submit" class="warning">全件削除する</button>
      <a href="<?= h($context->url('admin')) ?>">取り消す</a>
    </form>
  <?php endif; ?>
</section>
