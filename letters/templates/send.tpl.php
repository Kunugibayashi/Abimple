<?php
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
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($senders && $success === ''): ?>
    <?php Template::render('letters/templates/parts/notice'); ?>
    <form method="post">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <p>宛先　<strong><?= h($recipient['full_name']) ?></strong>（ID <?= h($recipient['id']) ?>）</p>
      <label>差出人
        <select name="from_character_id">
          <option value="">選択してください</option>
          <?php foreach ($senders as $id => $name): ?>
            <option value="<?= h($id) ?>"<?= (int) $id === $senderId ? ' selected' : '' ?>><?= h($name) ?>（ID <?= h($id) ?>）</option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>タイトル <small>最大100文字</small>
        <input name="title" maxlength="100" value="<?= h($title) ?>">
      </label>
      <label>メッセージ <small>最大10000文字</small>
        <textarea name="message" rows="10" maxlength="10000"><?= h($message) ?></textarea>
      </label>
      <button type="submit">送信</button>
    </form>
  <?php endif; ?>
  <nav class="actions">
    <?php if (!$senders): ?>
      <a href="<?= h(siteUrl('characters/src/list.php')) ?>">名簿一覧へ</a>
    <?php elseif (($_GET['from'] ?? '') === 'inbox'): ?>
      <a href="inbox_my_list.php">受信箱に戻る</a>
    <?php else: ?>
      <a href="<?= h(siteUrl('characters/src/' . ListNavigation::getUrl('characters'))) ?>">一覧に戻る</a>
    <?php endif; ?>
  </nav>
</section>
