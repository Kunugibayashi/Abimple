<?php
declare(strict_types=1);

final class Installation
{
  private readonly string $folder;
  private readonly string $marker;

  public function __construct(string $root, private readonly DatabaseInterface $database)
  {
    $this->folder = $root . '/core/db';
    $this->marker = $this->folder . '/installed.lock';
  }

  public function start(): void
  {
    // 保存先を列挙できないときは「ファイルなし」と扱わない。
    if ($this->hasMarker()) {
      $this->verify();
      return;
    }
    $guard = fopen($this->folder . '/setup.lock', 'c');
    if (!$guard || !flock($guard, LOCK_EX)) {
      throw new InstallationException('初期化のロックを取得できません。保存先の権限を確認してください。');
    }
    try {
      clearstatcache();
      if (!$this->hasMarker()) {
        $this->install();
      }
      $this->verify();
    } finally {
      fclose($guard);
    }
  }

  private function hasMarker(): bool
  {
    $entries = scandir($this->folder);
    if ($entries === false) {
      throw new InstallationException('設置完了ファイルの保存先を確認できません。');
    }
    return in_array('installed.lock', $entries, true);
  }

  private function install(): void
  {
    if ($this->database->hasExistingData()) {
      if (DB_DRIVER === 'mysql') {
        throw new InstallationException('この接頭辞は既に使用されています。config.php で別の接頭辞を指定してください。既存サイトの場合は設置完了ファイルを確認してください。');
      }
      throw new InstallationException('SQLiteの既存データがあります。設置中断の有無と、対応する設置完了ファイルを確認してください。');
    }
    $installationId = bin2hex(random_bytes(16));
    $this->database->createTables();
    $this->database->verifyTables();
    $connection = $this->database->connection('system_settings');
    $table = $this->database->table('system_settings');
    $statement = $connection->prepare("INSERT INTO $table (setting_name, setting_value) VALUES (?, ?)");
    $statement->execute(['installation_id', $installationId]);
    $this->verifyDatabaseId($installationId);

    // 同じディレクトリ内で完成したファイルだけを公開する。
    $temporary = $this->folder . '/setup_' . bin2hex(random_bytes(12)) . '.tmp';
    try {
      if (file_put_contents($temporary, $installationId, LOCK_EX) !== 32 ||
          !rename($temporary, $this->marker)) {
        throw new InstallationException('設置完了ファイルの保存に失敗しました。初期化は未完了です。');
      }
    } finally {
      if (is_file($temporary)) {
        unlink($temporary);
      }
    }
  }

  private function verify(): void
  {
    if (is_link($this->marker) || !is_file($this->marker) || !is_readable($this->marker)) {
      throw new InstallationException('設置完了ファイルを読み取れません。');
    }
    $fileId = file_get_contents($this->marker, false, null, 0, 33);
    if ($fileId === false) {
      throw new InstallationException('設置完了ファイルを読み取れません。');
    }
    if (!$this->validId($fileId)) {
      throw new InstallationException('設置完了ファイルの形式が正しくありません。');
    }
    $this->database->verifyTables();
    $this->verifyDatabaseId($fileId);
  }

  private function validId(mixed $value): bool
  {
    return is_string($value) && preg_match('/\A[0-9a-f]{32}\z/', $value) === 1;
  }

  private function verifyDatabaseId(string $fileId): void
  {
    $table = $this->database->table('system_settings');
    $statement = $this->database->connection('system_settings')->prepare(
      "SELECT setting_value FROM $table WHERE setting_name = ?"
    );
    $statement->execute(['installation_id']);
    $databaseId = $statement->fetchColumn();
    if (!$this->validId($databaseId) || $databaseId !== $fileId || $statement->fetch() !== false) {
      throw new InstallationException('設置情報が一致しません。接続先と設置完了ファイルを確認してください。');
    }
  }
}
