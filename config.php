<?php
declare(strict_types=1);

// サイトの共通設定。設置先のURLに合わせて変更してください。
const SITE_TITLE = 'Abimple';
const SITE_ROOT = '/Abimple';
// CSS・JavaScript・ベル音の更新時に値を変更してください。
const SITE_UPDATE = '202612240001';
const CHAT_SOUND_FILE = 'pipipi.mp3'; // assets/sound/ 内のファイル名
const CHAT_LOG_SYSTEM_NAME = 'システム';
const PHP_MEMORY_LIMIT = '3072M'; // 管理用の全件出力とログ倉庫の一括出力
const SITE_TEMPLATE = 'template_1';
const CHAT_WHISPER_MODE = 1; // 1 はささやき可、0 は送信不可
const CHAT_ROOM_SHOW_ONLINE = 1; // 1 は閲覧者数を表示、0 は非表示
const CHAT_MULTI_ENTRY_MODE = 1; // 1 は管理者のみ複数入室可、0 は全員可

// SQLiteでは DB_DRIVER 以外のDB設定は使いません。
const DB_DRIVER = 'sqlite'; // sqlite または mysql
const DB_HOST = 'localhost';
const DB_PORT = 3306;
const DB_NAME = '';
const DB_USER = '';
const DB_PASSWORD = '';
// MySQLのテーブル名に付ける接頭辞です。通常は変更不要です。
// 初期値では abimple_system__ で始まるテーブル名をこのサイト専用とします。
// 同じDBに複数設置する場合は、新規設置時にサイトごとに異なる接頭辞を指定してください。
// 区切りの __ は自動で付きます。設置後は接頭辞を変更しないでください。
const DB_TABLE_PREFIX = 'abimple_system';

// 管理者本人がアカウントを作成した後、そのユーザー名を指定します。空欄では管理権限を付与しません。
const ADMIN_USERNAME = '';

// 私書の設定。0 は停止、1 は受信箱の全私書を公開、2 は個別のみ。
// 1 に切り替えると、以前の受信分も公開されます。
const SITE_LETTER_OPEN = 1;

const PAGING_LIMIT = 25;
const PAGING_LINK_COUNT = 6;
const SEARCH_KEY_LIMIT = 20;
const CHARACTER_ID_LABEL = 'ID';

// 名前・文字色・背景色は常に使用します。管理ユーザーには非表示の項目も表示します。
// 名簿の各項目は、表示名・文字数・表示の有無の順です。
const CHARACTER_FIELDS = [
  'full_name' => ['名前', 20, true],
  'color' => ['文字色', 7, true],
  'background_color' => ['背景色', 7, true],
  'gender' => ['性別', 10, true],
  'species' => ['種別', 10, true],
  'team' => ['所属', 10, true],
  'job' => ['仕事', 10, true],
  'free_1' => ['自由設定1', 20, true],
  'free_2' => ['自由設定2', 20, false],
  'free_3' => ['自由設定3', 20, false],
  'free_4' => ['自由設定4', 20, false],
  'free_5' => ['自由設定5', 20, true],
  'free_6' => ['自由設定6', 20, false],
  'free_7' => ['自由設定7', 20, false],
  'free_8' => ['自由設定8', 20, false],
  'free_9' => ['自由設定9', 20, true],
  'free_10' => ['自由設定10', 20, false],
  'free_11' => ['自由設定11', 20, false],
  'free_12' => ['自由設定12', 20, false],
  'comment' => ['コメント', 100, true],
  'url' => ['URL', 1000, true],
  'free_13' => ['自由設定13', 10000, true],
  'free_14' => ['自由設定14', 10000, false],
  'free_15' => ['自由設定15', 10000, false],
  'detail' => ['詳細', 10000, true],
];

// 選択式の項目は入力形式と「表示名 => 保存値」を指定します。
// 保存値は上記の文字数以内にしてください。未選択の値は空文字です。
const CHARACTER_CHOICES = [
  'gender' => ['radio', [
    '男' => '男',
    '女' => '女',
    'その他' => 'その他',
  ]],
  'species' => ['select', [
    '種別選択A' => '種別選択A',
    '種別選択B' => '種別選択B',
    '種別選択C' => '種別選択C',
  ]],
  'team' => ['select', [
    '所属選択A' => '所属選択A',
    '所属選択B' => '所属選択B',
    '所属選択C' => '所属選択C',
  ]],
  'free_1' => ['radio', [
    '自由設定1選択A' => '自由設定1選択A',
    '自由設定1選択B' => '自由設定1選択B',
    '自由設定1選択C' => '自由設定1選択C',
  ]],
  'free_2' => ['radio', [
    '自由設定2選択A' => '自由設定2選択A',
    '自由設定2選択B' => '自由設定2選択B',
    '自由設定2選択C' => '自由設定2選択C',
  ]],
  'free_3' => ['radio', [
    '自由設定3選択A' => '自由設定3選択A',
    '自由設定3選択B' => '自由設定3選択B',
    '自由設定3選択C' => '自由設定3選択C',
  ]],
  'free_4' => ['radio', [
    '自由設定4選択A' => '自由設定4選択A',
    '自由設定4選択B' => '自由設定4選択B',
    '自由設定4選択C' => '自由設定4選択C',
  ]],
  'free_5' => ['select', [
    '自由設定5選択A' => '自由設定5選択A',
    '自由設定5選択B' => '自由設定5選択B',
    '自由設定5選択C' => '自由設定5選択C',
  ]],
  'free_6' => ['select', [
    '自由設定6選択A' => '自由設定6選択A',
    '自由設定6選択B' => '自由設定6選択B',
    '自由設定6選択C' => '自由設定6選択C',
  ]],
  'free_7' => ['select', [
    '自由設定7選択A' => '自由設定7選択A',
    '自由設定7選択B' => '自由設定7選択B',
    '自由設定7選択C' => '自由設定7選択C',
  ]],
  'free_8' => ['select', [
    '自由設定8選択A' => '自由設定8選択A',
    '自由設定8選択B' => '自由設定8選択B',
    '自由設定8選択C' => '自由設定8選択C',
  ]],
];

// 名簿のプロフィール画像は true で有効、false で管理ユーザーのみ登録・表示できます。
const CHARACTER_IMAGE_ENABLED = true;
// プロフィール画像1枚あたりのアップロード上限をバイト単位で指定します（初期値は2 MiB）。
const CHARACTER_IMAGE_LIMIT = 2097152;

// 名簿の自由設定をダイスの計算式で使う場合は、使いたい項目の false を true に変更してください。
// 例　free_12 の表示名が「攻撃力」の場合、true にすると 2d6+{攻撃力} と入力できます。
const CHARACTER_DICE_FIELDS = [
  'free_1' => false,
  'free_2' => false,
  'free_3' => false,
  'free_4' => false,
  'free_5' => false,
  'free_6' => false,
  'free_7' => false,
  'free_8' => false,
  'free_9' => false,
  'free_10' => false,
  'free_11' => false,
  'free_12' => false,
];
