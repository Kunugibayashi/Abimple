<?php
/** @var array $post */
?>
<label>タイトル <small>必須・最大100文字</small>
  <input type="text" name="title" maxlength="100" value="<?= h($post['title']) ?>">
</label>
<label>メッセージ <small>必須・最大10000文字</small>
  <textarea name="message" rows="12" maxlength="10000"><?= h($post['message']) ?></textarea>
</label>
<?php Template::render('templates/parts/html_help'); ?>
<details>
  <summary>本文で使えるHTMLタグ</summary>
  <p>改行はそのまま表示されます。ルビには ruby、rt、rp を使えます。</p>
  <p><code>&lt;ruby&gt;漢字&lt;rt&gt;かんじ&lt;/rt&gt;&lt;/ruby&gt;</code></p>
  <p>span と div には class、span には文字色や大きさ、太字、斜体、下線などの style を指定できます。</p>
  <p><code>&lt;span style="color:teal; font-weight:bold;"&gt;本文&lt;/span&gt;</code></p>
</details>
