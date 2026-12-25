<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/init.php';
[$context] = openChatRoom($database);
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  header('Allow: GET');
  http_response_code(405);
  exit;
}
$auth->requireAdmin();
ChatLogExport::admin($context, false);
