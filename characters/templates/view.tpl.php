<?php
/** @var string $title */
/** @var array|null $user */
/** @var string $action */
/** @var int $id */
/** @var array $character */
/** @var array<string, array{string, int, bool}> $fields */
/** @var bool $imageEnabled */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
?>
<section class="panel">
  <h1><?= h($title) ?></h1>
  <?php if (Administrator::isAdmin($user)): ?>
    <p class="note">管理ユーザーはすべての名簿を編集・削除できます。非表示に設定した項目も表示されます。
    </p>
  <?php endif; ?>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($success === ''): ?>
    <?php if ($action === 'view' || $action === 'delete'): ?>
      <?php if ($character['image_file'] !== '' && $imageEnabled): ?>
        <?php $imageUrl = 'profile_image.php?file=' . rawurlencode($character['image_file']); ?>
      <a href="<?= h($imageUrl) ?>" target="_blank" rel="noopener">
        <img class="portrait" alt="プロフィール画像を別窓で表示" src="<?= h($imageUrl) ?>">
      </a>
      <?php endif; ?>
      <?php Template::render('characters/templates/parts/profile', compact('character', 'fields')); ?>
      <?php if ($action === 'delete'): ?>
        <form method="post">
          <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
          <p>データ削除とともにアップロードした名簿画像が削除されます。私書、チャットルーム、ログ保管庫のログは削除されません。</p>
          <p>この名簿を削除しますか？</p>
          <button type="submit">はい</button>
        </form>
      <?php endif; ?>
    <?php else: ?>
      <?php Template::render('characters/templates/parts/form', compact('character', 'fields', 'action', 'tokenName', 'imageEnabled')); ?>
    <?php endif; ?>
  <?php endif; ?>
  <div class="actions">
    <?php if ($success !== '' && $action !== 'delete'): ?>
      <a href="view.php?id=<?= h($id) ?>">登録内容を確認</a>
    <?php endif; ?>
    <?php if ($action === 'signup'): ?>
      <a href="list.php">名簿へ</a>
    <?php elseif ($action !== 'view' || ($_GET['from'] ?? '') !== 'log'): ?>
      <a href="<?= h(ListNavigation::getUrl('characters')) ?>">一覧に戻る</a>
    <?php endif; ?>
  </div>
</section>
