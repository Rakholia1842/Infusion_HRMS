<?php
// Serves an offer letter PDF. offers/ itself is not public.
// HR and Admin can open any offer; an employee only their own (file name starts with their uid).
require_once "../init.php";

hrms_require_login();

$basename = basename((string) ($_GET['file'] ?? '')); // Prevent path traversal
$root = realpath(__DIR__ . '/../offers');
$filePath = $basename !== '' ? realpath($root . DIRECTORY_SEPARATOR . $basename) : false;

if (!$filePath || !is_file($filePath) || strpos($filePath, $root . DIRECTORY_SEPARATOR) !== 0) {
    http_response_code(404);
    exit('File not found.');
}

$uid = (string) ($_SESSION['user_uid'] ?? '');
if (!hrms_has_department(['HR', 'Admin']) && ($uid === '' || strpos($basename, $uid . '_') !== 0)) {
    http_response_code(403);
    exit('You do not have access to this file.');
}

header('X-Content-Type-Options: nosniff');
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $basename . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;
