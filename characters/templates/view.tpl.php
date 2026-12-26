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
    <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong>
      <?php if ($action === 'delete'): ?>
        <br>管理ユーザーは<strong class="point">すべてのキャラクターの削除が可能</strong>です。
      <?php elseif ($action !== 'view'): ?>
        <?php if ($action === 'edit'): ?><br>管理ユーザーは<strong class="point">すべての名簿の更新が可能</strong>です。<?php endif; ?>
        <br>管理ユーザーは非表示にしているすべてのカラムが表示されます。
      <?php endif; ?>
    </p>
  <?php endif; ?>
  <?php Template::render('templates/parts/messages', compact('errors', 'success') + [
    'detailUrl' => $success !== '' && $action !== 'delete' ? 'view.php?id=' . $id : null,
  ]); ?>
  <?php if ($success === ''): ?>
    <?php if ($action === 'view'): ?>
      <?php if ($character['image_file'] !== '' && $imageEnabled): ?>
        <?php $imageUrl = 'profile_image.php?file=' . rawurlencode($character['image_file']); ?>
      <a class="portrait-wrap" href="<?= h($imageUrl) ?>" target="_blank" rel="noopener">
        <img class="portrait" alt="プロフィール画像を別窓で表示" src="<?= h($imageUrl) ?>">
      </a>
      <?php endif; ?>
      <?php Template::render('characters/templates/parts/profile', compact('character', 'fields')); ?>
    <?php elseif ($action === 'delete'): ?>
      <form method="post" class="confirmation">
        <p><strong class="point"><?= h($character['id']) ?>：<?= h($character['full_name']) ?></strong> を削除します。</p>
        <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
        <p>データ削除とともにアップロードした名簿画像が削除されます。私書、チャットルーム、ログ保管庫のログは削除されません。</p>
        <p>よろしいですか？</p>
        <button type="submit" class="warning">はい</button>
      </form>
    <?php else: ?>
      <?php Template::render('characters/templates/parts/form', compact('character', 'fields', 'action', 'tokenName', 'imageEnabled')); ?>
    <?php endif; ?>
  <?php endif; ?>
  <?php if ($action !== 'view' || ($_GET['from'] ?? '') !== 'log'): ?>
    <div class="page-back-wrap">
      <?php if ($action === 'signup'): ?>
        <a class="button" href="list.php">名簿へ</a>
      <?php else: ?>
        <a class="button" href="<?= h(ListNavigation::getUrl('characters')) ?>">一覧に戻る</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</section>
