<?php
declare(strict_types=1);

final class LogWarehouse
{
  public const NOT_FOUND_MESSAGE = 'ログが存在しません。';
  private const ROOT = APP_ROOT . '/chat_log_html/files/';
  private PDO $connection;
  private string $table;

  public function __construct(private readonly DatabaseInterface $database)
  {
    $this->connection = $database->connection('chat_log_files');
    $this->table = $database->table('chat_log_files');
  }

  public static function path(array $record): ?string
  {
    $name = $record['file_name'];
    $file = self::ROOT . $name;
    return preg_match('/^[1-9][0-9]*_[a-f0-9]{64}\.html$/D', $name) && is_file($file)
      && !is_link($file) && is_readable($file) ? $file : null;
  }

  public function find(int $id): ?array
  {
    $statement = $this->connection->prepare("SELECT * FROM {$this->table} WHERE id = ?");
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
  }

  public function delete(int $id): string
  {
    return $this->database->transaction($this->connection, function () use ($id) {
      $record = $this->find($id);
      if (!$record) {
        return self::NOT_FOUND_MESSAGE;
      }
      $query = $this->connection->prepare("DELETE FROM {$this->table} WHERE id = ?");
      $query->execute([$id]);
      if ($query->rowCount() !== 1) {
        return self::NOT_FOUND_MESSAGE;
      }
      $path = self::path($record);
      $others = $this->connection->prepare("SELECT COUNT(*) FROM {$this->table} WHERE file_name = ?");
      $others->execute([$record['file_name']]);
      if ($path && !$others->fetchColumn() && !unlink($path)) {
        throw new RuntimeException('ログを削除できません。');
      }
      return ($path ? '' : 'ログファイルは削除済みです。') . 'ログを削除しました。';
    });
  }

  public static function downloadName(array $record): string
  {
    $date = json_decode($record['participants'], true)['last_log_at'] ?? $record['created_at'];
    $time = (new DateTimeImmutable($date, new DateTimeZone('UTC')))
      ->setTimezone(new DateTimeZone(date_default_timezone_get()));
    return $time->format('Ymd_His') . '_' . mb_strcut(logFilePart($record['room_title']), 0, 210) . '.html';
  }

  public function download(bool $bundle): void
  {
    $records = $this->connection->query("SELECT * FROM {$this->table} ORDER BY id DESC")->fetchAll();
    $files = [];
    $names = [];
    foreach ($records as $record) {
      if ($path = self::path($record)) {
        $name = self::downloadName($record);
        // 同じ秒・同名の会話でも、索引とZIP内のファイルを一対一で対応させる。
        $base = substr($name, 0, -5);
        for ($suffix = 2; isset($files[mb_strtolower($name)]); $suffix++) {
          $name = $base . '_' . $suffix . '.html';
        }
        $names[$record['id']] = $name;
        $files[mb_strtolower($name)] = [$name, $path];
      }
    }
    ob_start();
    Template::render('chat_log_html/templates/index', compact('records', 'names'));
    $index = ob_get_clean();
    if (!$bundle) {
      header('Content-Disposition: attachment; filename="index.html"');
      echo $index;
      return;
    }

    $file = self::ROOT . bin2hex(random_bytes(20)) . '.zip';
    $zip = new ZipArchive();
    if ($zip->open($file, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
      throw new RuntimeException('一括出力の準備に失敗しました。');
    }
    try {
      if (!$zip->addFromString('index.html', $index)) {
        throw new RuntimeException('索引を出力できません。');
      }
      foreach ($files as [$name, $path]) {
        if (!$zip->addFile($path, $name)) {
          throw new RuntimeException('ファイルを出力できません。');
        }
      }
      if (!$zip->close()) {
        throw new RuntimeException('一括出力できません。');
      }
      header('Content-Type: application/zip');
      sendLogFileName(date('YmdHi') . '_' . logFilePart(SITE_TITLE) . '_SiteLogData.zip', 'SiteLogData.zip');
      ignore_user_abort(true);
      readfile($file);
    } finally {
      unset($zip);
      if (is_file($file)) {
        unlink($file);
      }
    }
  }
}
