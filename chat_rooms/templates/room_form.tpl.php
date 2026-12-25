<?php
/** @var string $title */
/** @var string $action */
/** @var array $values */
/** @var string $tokenName */
/** @var string[] $errors */
/** @var string $success */
?>
<section class="panel">
  <h1><?= h($title) ?></h1>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <?php if ($success === '' && ($action !== 'delete' || !$errors)): ?>
    <form method="post">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
      <?php if ($action === 'delete'): ?>
        <p>ルーム「<?= h($values['room_directory']) ?>」（ID <?= h($values['id']) ?>）を削除しますか？</p>
        <p>ルーム内のファイル、設定、入室記録、発言、拡張機能の専用データも削除します。未保存の会話は再保存できなくなります。</p>
        <p>ログ倉庫に保存済みのHTMLは残ります。</p>
      <?php else: ?>
        <label>ルーム識別子
          <input name="room_directory" maxlength="20" value="<?= h($values['room_directory']) ?>">
          <small>半角英数字とアンダースコアで20文字以内。default は使用できません。</small>
        </label>
        <?php if ($action === 'edit'): ?>
          <p>ルーム識別子を変更すると、ルーム内のCSS・画像・拡張機能などのファイルのURLが変わります。入室中の方の画面でエラーが発生することがあります。</p>
        <?php endif; ?>
        <label>一覧への掲載
          <select name="published">
            <?php foreach ([0 => '表示しない', 1 => '表示する'] as $value => $label): ?>
              <option value="<?= h($value) ?>"<?= (int) $values['published'] === $value ? ' selected' : '' ?>><?= h($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>表示順序 <small>半角数字5桁以内</small>
          <input name="display_order" inputmode="numeric" maxlength="5" value="<?= h($values['display_order']) ?>">
        </label>
      <?php endif; ?>
      <div class="actions">
        <button type="submit"><?= ['signup' => '登録する', 'edit' => '保存する', 'delete' => '削除する'][$action] ?></button>
        <a href="list.php">取り消す</a>
      </div>
    </form>
  <?php else: ?>
    <a href="list.php">管理一覧に戻る</a>
  <?php endif; ?>
</section>
