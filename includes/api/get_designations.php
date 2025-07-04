<?php
require_once "../../init.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$stmt = $pdo->query("SELECT title FROM designations ORDER BY title ASC");
$designations = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo json_encode($designations);
