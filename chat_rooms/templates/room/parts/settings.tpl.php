<?php
/** @var RoomContext $context */
/** @var array $settings */
/** @var array<int, array{id: int, full_name: string, last_seen_at: string}> $members */
/** @var array<int, array{entry_key: string, secret_type: int, ended_at: string}> $failures */
/** @var string $tokenName */
/** @var string $deckSnapshot */
/** @var string[] $errors */
/** @var string $success */
?>
<section class="panel room-management">
  <h1>チャットルーム管理画面</h1>
  <p class="admin-notice"><strong>管理ユーザーでログインしています。</strong><br>ルーム　<?= h($context->directory) ?><br>
    部屋の文字色や背景色は管理画面には反映されません。</p>
  <?php require $context->part('extensions'); ?>
  <h2>ログ取得</h2>
  <p><a class="button download-button" href="<?= h($context->url('admin_room_log', 'download')) ?>">ルームログ全出力</a></p>
  <p class="note">このルームのDBに残っているログを、ささやきを除いてすべてダウンロードします。<br>
    ログ出力に失敗した場合などに使用してください。負荷が高いため、短時間に連続で行わないでください。</p>
  <p><a class="button download-button" href="<?= h($context->url('admin_whisper_log', 'download')) ?>">ささやきログ全出力</a></p>
  <p class="note">このルームのDBに残っている全ユーザーのささやきをダウンロードします。<br>
    管理者がささやきを閲覧できることを、利用者に事前にお知らせください。</p>
  <?php Template::render('templates/parts/messages', compact('errors', 'success')); ?>
  <h2 id="id-room-members-heading">入室者一覧</h2>
  <?php if (!$members): ?>
    <p>なし</p>
  <?php else: ?>
    <table class="room-member-list" aria-labelledby="id-room-members-heading">
      <thead>
        <tr>
          <th scope="col">キャラクター名</th>
          <th scope="col">最終通信日時</th>
          <th scope="col">操作</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($members as $member): ?>
          <tr>
            <td><strong><?= h($member['full_name']) ?></strong></td>
            <td><?php Template::render('templates/parts/date', ['date' => $member['last_seen_at']]); ?></td>
            <td>
              <form method="post" class="actions">
                <input type="hidden" name="operation" value="force_exit">
                <input type="hidden" name="target" value="<?= h($member['id']) ?>">
                <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName . '_force_exit_' . $member['id'])) ?>">
                <button type="submit">強制退室</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
  <?php foreach ($failures as $failure): ?>
    <form method="post" class="actions">
      <span><?php Template::render('templates/parts/date', ['date' => $failure['ended_at']]); ?>
        <?= $failure['secret_type'] === 1 ? 'ログ削除未完了・利用停止中' : 'ログ処理未完了' ?></span>
      <input type="hidden" name="operation" value="retry">
      <input type="hidden" name="target" value="<?= h($failure['entry_key']) ?>">
      <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName . '_retry_' . $failure['entry_key'])) ?>">
      <button type="submit"><?= $failure['secret_type'] === 0 ? '再保存' : '再実行' ?></button>
    </form>
  <?php endforeach; ?>
  <h2>ルーム設定</h2>
  <form method="post" class="room-settings">
    <input type="hidden" name="token" value="<?= h(Csrf::token($tokenName)) ?>">
    <label>ルームタイトル<span class="required">必須</span><input name="title" maxlength="100" value="<?= h($settings['title']) ?>"><small>最大100文字</small></label>
    <label>説明<span class="required">必須</span><textarea name="guide" rows="4" maxlength="2000"><?= h($settings['guide']) ?></textarea><small>最大2000文字</small></label>
    <?php
    $themeNames = [
      'top' => ['default' => 'デフォルト', 'template_1' => 'シンプル四角', 'template_2' => 'シンプル背景あり', 'template_3' => 'シンプル四角背景あり'],
      'log' => ['default' => 'デフォルト', 'template_1' => '背景色なし情報量重視'],
    ];
    ?>
    <div class="settings-pair">
      <?php foreach (['top' => 'トップ用テーマ', 'log' => 'ログ用テーマ'] as $type => $label): ?>
        <label><?= h($label) ?>
          <select name="<?= h($type) ?>_theme">
            <?php foreach (Room::themes($context, $type) as $theme): ?>
              <option value="<?= h($theme) ?>"<?= $settings[$type . '_theme'] === $theme ? ' selected' : '' ?>><?= h($themeNames[$type][$theme] ?? $theme) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      <?php endforeach; ?>
    </div>
    <label>自由設定
      <select name="allow_free_settings">
        <option value="0"<?= !$settings['allow_free_settings'] ? ' selected' : '' ?>>許可しない</option>
        <option value="1"<?= $settings['allow_free_settings'] ? ' selected' : '' ?>>空室時に利用者がタイトルと説明を変更できる</option>
      </select>
    </label>
    <label>公開区分
      <select name="secret_type">
        <?php foreach ([0 => '公開', 2 => 'キーワード', 1 => 'シークレット'] as $value => $label): ?>
          <option value="<?= h($value) ?>"<?= (int) $settings['secret_type'] === $value ? ' selected' : '' ?>><?= h($label) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <p class="note">公開ルームは入室キーワードが不要です。全員が退室すると、今回のログをログ倉庫に保存します。<br>
      キーワードルームは空室時に管理ユーザーのみキーワードを設定できます。全員が退室してもキーワードとログは残ります。<br>
      シークレット部屋は空室時に利用者がキーワードを設定できます。全員が退室すると、ログを削除し、キーワードをリセットします。</p>
    <p class="note">公開区分を変更しても過去のログやキーワードは削除されません。公開に変更すると、それまでの通常発言も公開対象になります。</p>
    <label>自動退室までの時間（分）<small>0で無効</small>
      <input name="auto_exit_minutes" inputmode="numeric" value="<?= h($settings['auto_exit_minutes']) ?>">
    </label>
    <label>発言警告までの時間（分）<small>0で無効</small>
      <input name="reply_warning_minutes" inputmode="numeric" maxlength="10" value="<?= h($settings['reply_warning_minutes']) ?>">
    </label>
    <p class="note">入室後または自分の通常発言後、最初に他の参加者が通常発言をしてからの時間を計ります。<br>
      指定時間を過ぎると本人の発言欄に警告し、通常発言を送ると解除します。ささやきやダイスなどは対象外です。</p>
    <div class="settings-pair">
      <label>文字色 <span class="color-fields"><?php Template::render('templates/parts/color', [
        'name' => 'color', 'value' => $settings['color'], 'label' => '文字色',
      ]); ?></span></label>
      <label>背景色 <span class="color-fields"><?php Template::render('templates/parts/color', [
        'name' => 'background_color', 'value' => $settings['background_color'], 'label' => '背景色',
      ]); ?></span></label>
    </div>
    <p class="note">色の部分をクリックして選択するか、半角でカラーコード（例　#ffffff）を入力してください。</p>
    <label>背景画像のパスまたはHTTPSのURL
      <input name="background_image" maxlength="1000" value="<?= h($settings['background_image']) ?>">
      <small>例）<?= h(siteUrl('assets/images/sample.jpg')) ?></small>
    </label>
    <h2>おみくじ・山札</h2>
    <p class="note">結果を本人だけに表示する場合も、引いたことは全員に伝わります。</p>
    <input type="hidden" name="deck_snapshot" value="<?= h($deckSnapshot) ?>">
    <?php foreach (Room::GAMES as $key => $label): ?>
      <fieldset>
        <legend><?= h($label) ?></legend>
        <div class="settings-pair">
          <label>ボタンの表示
            <select name="<?= h($key) ?>_enabled">
              <option value="0"<?= !$settings[$key . '_enabled'] ? ' selected' : '' ?>>表示しない</option>
              <option value="1"<?= $settings[$key . '_enabled'] ? ' selected' : '' ?>>表示する</option>
            </select>
          </label>
          <label>結果の公開範囲
            <select name="<?= h($key) ?>_type">
              <?php foreach ([2 => '全員', 1 => '本人のみ'] as $number => $type): ?>
                <option value="<?= h($number) ?>"<?= (int) $settings[$key . '_type'] === $number ? ' selected' : '' ?>><?= h($type) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>
        <label>ボタン名（10文字まで）
          <input name="<?= h($key) ?>_name" value="<?= h($settings[$key . '_name']) ?>" maxlength="10">
        </label>
        <label>内容（10000文字まで）
          <textarea name="<?= h($key) ?>_text" rows="4" maxlength="10000"><?= h($settings[$key . '_text']) ?></textarea>
        </label>
        <?php if ($key === 'deck'): ?>
          <p class="note">カード名を半角カンマで区切ります。先頭の 0# は裏、1# は表です。省略したカードには 0# が付きます。カード名に # は使えません。</p>
        <?php else: ?>
          <p class="note">候補を半角カンマで区切ります。候補内の改行は、そのまま抽選結果に反映されます。</p>
        <?php endif; ?>
        <button type="button" class="preview-button" data-game="<?= h($key) ?>">プレビュー</button>
        <output class="game-preview" aria-live="polite"></output>
      </fieldset>
    <?php endforeach; ?>
    <label>追加CSS<textarea name="room_css" rows="5" maxlength="10000"><?= h($settings['room_css']) ?></textarea></label>
    <p class="note">このルームのチャット画面やルームトップ、出力ログに適用するCSSを記述します。最大10000文字。「&lt;」は使用できません。</p>
    <p>作成日　<?php Template::render('templates/parts/date', ['date' => $settings['created_at']]); ?><br>
      更新日　<?php Template::render('templates/parts/date', ['date' => $settings['updated_at']]); ?></p>
    <button type="submit">更新</button>
  </form>
  <h2>ルーム内のログ</h2>
  <?php if ($members): ?>
    <p>入室者がいるため、ログは削除できません。</p>
  <?php else: ?>
    <a href="<?= h($context->url('delete_logs')) ?>">ルーム内のログを全件削除</a>
  <?php endif; ?>
  <nav class="page-back-wrap">
    <a class="button" href="<?= h($context->url('room_top')) ?>">トップへ</a>
    <a class="button" href="<?= h(siteUrl('chat_rooms/src/list.php')) ?>">管理一覧へ</a>
  </nav>
</section>
<script src="<?= h(assetUrl(siteUrl('chat_rooms/js/admin.js'))) ?>"></script>
<script src="<?= h(assetUrl(siteUrl('assets/js/color.js'))) ?>"></script>
