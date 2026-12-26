<?php
/** @var array $post */
?>
<label>タイトル<span class="required">必須</span>
  <input type="text" name="title" maxlength="100" value="<?= h($post['title']) ?>">
  <small>最大 100 文字まで</small>
</label>
<label>メッセージ<span class="required">必須</span><span class="html-mark">HTML可</span>
  <textarea name="message" maxlength="10000"><?= h($post['message']) ?></textarea>
</label>
<small>最大 10000 文字。<?php Template::render('templates/parts/html_help'); ?></small>
