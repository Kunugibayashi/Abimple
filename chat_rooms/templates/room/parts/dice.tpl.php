<?php
/** @var RoomContext $context */
/** @var string $query */
/** @var int $visitId */
?>
<form class="game-form dice-form" method="post" action="<?= h($context->url('dice', 'api') . $query) ?>">
  <input type="hidden" name="token" value="<?= h(Csrf::token(RoomEntry::token($context, 'dice', $visitId))) ?>">
  <label>ダイス <input type="text" name="dice" placeholder="例　2d6&gt;=7 判定" maxlength="200" autocomplete="off"></label>
  <button type="submit">振る</button>
</form>
<a class="chat-detail" href="<?= h(siteUrl('manual/src/dice_info.php')) ?>" target="_blank" rel="noopener">ダイス記載</a>
<details class="dice-help chat-detail">
  <summary>ダイスの書き方</summary>
  <p>個数と面数を d でつなぎます。1回の指定は 1d1 ～ 10d100 です。例　2d6+1</p>
  <p>四則演算と括弧を使用できます。比較は &gt;、&gt;=、=、&lt;=、&lt; のいずれか1つです。空白の後にコメントを書けます。例　2d6&gt;=7 行動判定</p>
  <?php foreach (CHARACTER_DICE_FIELDS as $field): ?>
    <?php if (preg_match('/^free_[1-9]$/D', $field) && isset(CHARACTER_FIELDS[$field])): ?>
      <p>名簿の値を使う例　2d6+{<?= h(CHARACTER_FIELDS[$field][0]) ?>}</p>
    <?php endif; ?>
  <?php endforeach; ?>
</details>
