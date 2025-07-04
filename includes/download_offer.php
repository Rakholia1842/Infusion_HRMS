<?php
require_once "../init.php";

if (!isset($_SESSION['user_logged_in'])) {
  http_response_code(403);
  exit('Unauthorized');
}

$filename = $_GET['file'] ?? '';
$basename = basename($filename); // Prevent path traversal
$filePath = realpath("../offers/" . $basename);

if ($filePath && file_exists($filePath)) {
  header('Content-Type: application/pdf');
  header('Content-Disposition: inline; filename="' . $basename . '"');
  header('Content-Length: ' . filesize($filePath));
  readfile($filePath);
  exit;
} else {
  http_response_code(404);
  echo "File not found.";
}
