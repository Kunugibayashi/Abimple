<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
$auth->requireAdmin();
ChatLogExport::admin($context, false);
