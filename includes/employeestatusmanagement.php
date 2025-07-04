<?php
require_once "../init.php";

$hr_name = $_SESSION['user_uid'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = $_POST['employee_id'] ?? null;
    $newStatus = $_POST['new_status'] ?? null;

    if ($uid && in_array($newStatus, ['active', 'inactive'])) {
        if ($newStatus === 'active') {
            // Check if user already exists
            $checkStmt = $pdo->prepare("SELECT uid FROM users WHERE uid = :uid");
            $checkStmt->execute([':uid' => $uid]);

            if ($checkStmt->rowCount() === 0) {
                // Fetch data from employee_submissions and offer_inputs
                $dataStmt = $pdo->prepare("
                    SELECT es.name, es.email, oi.designation, oi.department  
                    FROM employee_submissions es
                    JOIN offer_inputs oi ON es.uid = oi.uid
                    WHERE es.uid = :uid
                ");
                $dataStmt->execute([':uid' => $uid]);
                $userData = $dataStmt->fetch(PDO::FETCH_ASSOC);

                if ($userData) {
                    // Set default password (e.g., "infusion123") – you should hash this!
                    $defaultPassword = password_hash('infusion123', PASSWORD_DEFAULT);

                    $insertStmt = $pdo->prepare("
                        INSERT INTO users (uid, name, email, password, role, department, status, name_active)
                        VALUES (:uid, :name, :email, :password, :role, :department, :status, :hr_name)
                    ");
                    $insertStmt->execute([
                        ':uid' => $uid,
                        ':name' => $userData['name'],
                        ':email' => $userData['email'],
                        ':password' => $defaultPassword,
                        ':role' => $userData['designation'],
                        ':department' => $userData['department'],
                        ':status' => 'active',
                        ':hr_name'=> $hr_name
                    ]);
                } else {
                    header("Location: ../public/dashboard?tab=active&fail=2");
                    exit;
                }
            } else {
                // If already exists, just update status to active
                $updateStmt = $pdo->prepare("UPDATE users SET status = 'active',  name_active = :hr_name WHERE uid = :uid");
                $updateStmt->execute([
                    ':hr_name'=> $hr_name,
                    ':uid' => $uid                    
                ]);
            }
        } else {
            // Inactivate user
            $updateStmt = $pdo->prepare("UPDATE users SET status = 'inactive', name_inactive	 =  :hr_name WHERE uid = :uid");
            $updateStmt->execute([
                    ':hr_name'=> $hr_name,
                    ':uid' => $uid                    
                ]);
        }

        header("Location: ../public/dashboard?tab=active&status_updated=1");
        exit;
    } else {
        echo "Invalid request.";
    }
} else {
    echo "Invalid method.";
}
