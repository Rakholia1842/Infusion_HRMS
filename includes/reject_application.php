<?php
require_once "../init.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['employee_id'])) {
    $employeeId = $_POST['employee_id'];

    $stmt = $pdo->prepare("UPDATE employee_submissions SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$employeeId]);

    // Redirect back to dashboard
    header("Location: ../public/hr_dashboard.php");
    exit;
} else {
    echo "Invalid request.";
}
