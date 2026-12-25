<?php
/** @var array<string, string> $criteria */
/** @var array<string, array> $searchFields */
?>
<details class="roster-search"<?= array_filter($criteria, 'strlen') ? ' open' : '' ?>>
  <summary>検索条件</summary>
  <form method="post" action="list.php">
    <input type="hidden" name="token" value="<?= h(Csrf::token('character_search')) ?>">
    <div class="search-fields">
      <?php foreach ($searchFields as $key => [$label]): ?>
        <label><?= h($label) ?><input maxlength="<?= h(SEARCH_KEY_LIMIT) ?>" name="<?= h($key) ?>" value="<?= h($criteria[$key] ?? '') ?>"></label>
      <?php endforeach; ?>
    </div>
    <div class="actions"><button>AND検索</button><a href="list.php">解除</a></div>
  </form>
</details>
