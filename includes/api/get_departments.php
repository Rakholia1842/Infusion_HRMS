<?php
require_once "../../init.php";

header('Content-Type: application/json');

// Only allow if user is logged in
if (!isset($_SESSION['user_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$stmt = $pdo->query("SELECT name FROM departments ORDER BY name ASC");
$departments = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo json_encode($departments);
