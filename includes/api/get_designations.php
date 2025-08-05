<?php
require_once "../../init.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Fetch both ID and title
$stmt = $pdo->query("SELECT id, title FROM designations ORDER BY title ASC");
$designations = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($designations);