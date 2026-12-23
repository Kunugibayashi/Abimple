<?php
declare(strict_types=1);

final class LetterExport
{
  private static function render(string $template, array $data): string
  {
    ob_start();
    try {
      Template::render('letters/templates/export/' . $template, $data);
      return ob_get_contents();
    } finally {
      ob_end_clean();
    }
  }

  public static function download(LetterRepository $repository, array $user, bool $isInbox): void
  {
    $box = $isInbox ? 'inbox' : 'outbox';
    $heading = $isInbox ? '受信箱' : '送信箱';
    $directory = APP_ROOT . '/letter_' . $box . '_html/';
    $path = $directory . bin2hex(random_bytes(16)) . '.zip';
    $owner = preg_replace('/[^a-zA-Z0-9_-]+/', '_', $user['user_name']);
    $indexFile = $owner . '_index.html';
    $messageFile = $owner . '_' . $box . '.html';
    $archive = new ZipArchive();
    if ($archive->open($path, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
      throw new RuntimeException('私書のZIPを作成できません。');
    }

    try {
      // 同じ1回の取得結果から索引と本文を構築する。他の利用者の出力ファイルは読み込まない。
      $rows = [];
      $body = self::render('header', compact('heading'));
      foreach ($repository->getPersonal($isInbox, $user['id'], true) as $letter) {
        $rows[] = array_diff_key($letter, ['message' => true]);
        $body .= self::render('message', compact('letter', 'indexFile'));
      }
      $body .= self::render('footer', []);
      $index = self::render('index', compact('rows', 'heading', 'messageFile', 'isInbox'));
      if (!$archive->addFromString($indexFile, $index) || !$archive->addFromString($messageFile, $body)) {
        throw new RuntimeException('私書のHTMLを保存できません。');
      }
      SiteStyles::addToArchive($archive, 'letters');
      if (!$archive->close()) {
        throw new RuntimeException('私書のZIPを保存できません。');
      }
      $site = logFilePart(SITE_TITLE);
      $name = date('YmdHi') . '_' . $site . '_' . $owner . '_' . ucfirst($box) . 'Data.zip';
      header('Content-Type: application/zip');
      header("Content-Disposition: attachment; filename=\"$box.zip\"; filename*=UTF-8''" . rawurlencode($name));
      header('Content-Length: ' . filesize($path));
      ignore_user_abort(true);
      readfile($path);
    } finally {
      unset($archive);
      if (is_file($path)) {
        unlink($path);
      }
    }
  }
}
