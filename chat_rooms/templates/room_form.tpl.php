<?php
/** @var string $title */
/** @var string $action */
/** @var array $values */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
$showForm = $success === '' && ($action !== 'delete' || !$errors);
?>
<section class="panel">
  <h1><?= h($title) ?></h1>
  <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong>
    <?php if ($action === 'edit'): ?><br>
      roomdir を変更してもルームの画面URLは変わりません。CSS・画像・拡張機能などのファイルのURLが変わります。<br>
      入室者がいる場合、<strong class="point">入室中の画面でエラーが発生することがあります。</strong>
    <?php endif; ?>
  </p>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($showForm): ?>
    <form method="post"<?= $action === 'delete' ? ' class="confirmation"' : '' ?>>
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <?php if ($action === 'delete'): ?>
        <p><strong class="point"><?= h($values['room_directory']) ?></strong>（ID <?= h($values['id']) ?>）を削除します。</p>
        <p>ルーム内のファイル、設定、入室記録、発言、このルーム専用の拡張機能データを<strong class="point">すべて削除</strong>します。未保存の会話は再保存できなくなります。</p>
        <p>ログ倉庫に保存済みのHTMLと、拡張機能がサイト全体で共有しているデータは残ります。</p>
        <p>よろしいですか？</p>
      <?php else: ?>
        <label>roomdir<span class="required">必須</span>
          <input name="room_directory" maxlength="20" value="<?= h($values['room_directory']) ?>">
          <small>最大 20 文字まで。ルームのディレクトリ名に使用されます。半角英数字とアンダースコアのみ。default は使用できません。</small>
        </label>
        <label>一覧に表示するか<span class="required">必須</span>
          <select name="published">
            <?php foreach ([0 => '表示しない', 1 => '表示する'] as $value => $label): ?>
              <option value="<?= h($value) ?>"<?= (int) $values['published'] === $value ? ' selected' : '' ?>><?= h($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>表示順序<span class="required">必須</span>
          <input name="display_order" inputmode="numeric" maxlength="5" value="<?= h($values['display_order']) ?>">
          <small>半角数字5桁以内。小さい番号ほど上に表示されます。</small>
        </label>
      <?php endif; ?>
      <div class="actions">
        <button type="submit"<?= $action === 'delete' ? ' class="warning"' : '' ?>><?= $action === 'delete' ? 'はい' : '登録' ?></button>
      </div>
    </form>
  <?php endif; ?>
  <div class="page-back-wrap">
    <a class="button" href="list.php">一覧に戻る</a>
  </div>
</section>
