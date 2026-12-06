<?php
require_once "../init.php";

hrms_require_department(['HR', 'Admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['employee_id'])) {
    $employeeId = $_POST['employee_id'];

    $stmt = $pdo->prepare("UPDATE employee_submissions SET status = 'rejected' WHERE uid = ?");
    $stmt->execute([$employeeId]);

    // Redirect back to dashboard
    header("Location: ../public/dashboard");
    exit;
} else {
    echo "Invalid request.";
}
