<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405);
  exit;
}
$warehouse = new LogWarehouse($database);
$mode = $_GET['mode'] ?? 'view';
if (in_array($mode, ['index', 'zip'], true)) {
  $auth->requireUser();
  ini_set('memory_limit', PHP_MEMORY_LIMIT);
  $warehouse->download($mode === 'zip');
  exit;
}
$record = $warehouse->find((int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT));
if (!$record || !($file = LogWarehouse::path($record))) {
  http_response_code(404);
  exit('ログが存在しません。');
}
header("Content-Security-Policy: sandbox; default-src 'none'; style-src 'unsafe-inline'");
sendLogFileName(LogWarehouse::downloadName($record), 'log_' . $record['id'] . '.html', $mode !== 'file');
readfile($file);
