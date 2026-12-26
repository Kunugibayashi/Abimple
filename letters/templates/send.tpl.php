<?php
/** @var bool $isAdmin */
/** @var array $recipient */
/** @var array<int, string> $senders */
/** @var int $senderId */
/** @var string $title */
/** @var string $message */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
?>
<section class="panel letters">
  <h1>私書送信</h1>
  <?php if ($isAdmin): ?>
    <p>管理ユーザーでログインしています。</p>
  <?php endif; ?>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($senders && $success === ''): ?>
    <?php Template::render('letters/templates/parts/notice'); ?>
    <form method="post">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <p><strong>宛先</strong><br><?= h($recipient['id']) ?>：<?= h($recipient['full_name']) ?></p>
      <label>差出人<span class="required">必須</span>
        <select name="from_character_id">
          <option value="">選択してください</option>
          <?php foreach ($senders as $id => $name): ?>
            <option value="<?= h($id) ?>"<?= (int) $id === $senderId ? ' selected' : '' ?>><?= h($name) ?>（ID <?= h($id) ?>）</option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>タイトル<span class="required">必須</span>
        <input name="title" maxlength="100" value="<?= h($title) ?>">
        <small>最大 100 文字</small>
      </label>
      <label>メッセージ<span class="required">必須</span>
        <textarea name="message" rows="10" maxlength="10000"><?= h($message) ?></textarea>
        <small>最大 10000 文字</small>
      </label>
      <button type="submit">送信</button>
    </form>
  <?php endif; ?>
  <nav class="page-back-wrap">
    <?php if (!$senders): ?>
      <a class="button" href="<?= h(siteUrl('characters/src/list.php')) ?>">名簿一覧へ</a>
    <?php elseif (($_GET['from'] ?? '') === 'inbox'): ?>
      <a class="button" href="inbox_my_list.php">受信箱に戻る</a>
    <?php else: ?>
      <a class="button" href="<?= h(siteUrl('characters/src/' . ListNavigation::getUrl('characters'))) ?>">一覧に戻る</a>
    <?php endif; ?>
  </nav>
</section>
