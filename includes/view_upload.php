<?php
// Serves a stored upload to a signed-in user. uploads/ itself is not public.
// HR and Admin can open any upload; anyone else only files under their own uid.
require_once "../init.php";

hrms_require_login();

$root = realpath(__DIR__ . '/../uploads');
$requested = (string) ($_GET['path'] ?? '');
// Stored paths look like "../uploads/..." relative to public/ or includes/.
$file = realpath(__DIR__ . '/' . $requested);

if ($root === false || $file === false || !is_file($file) || strpos($file, $root . DIRECTORY_SEPARATOR) !== 0) {
    http_response_code(404);
    exit('File not found.');
}

$uid = (string) ($_SESSION['user_uid'] ?? '');
// Form uploads are stored as uploads/forms/<form id>/<uid>/<file>.
$ownFile = $uid !== '' && strpos(str_replace(DIRECTORY_SEPARATOR, '/', $file), '/' . $uid . '/') !== false;
if (!hrms_has_department(['HR', 'Admin']) && !$ownFile) {
    http_response_code(403);
    exit('You do not have access to this file.');
}

$types = [
    'pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'csv' => 'text/csv',
];
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$type = $types[$ext] ?? 'application/octet-stream';
$inline = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'], true);

header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . $type);
header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
