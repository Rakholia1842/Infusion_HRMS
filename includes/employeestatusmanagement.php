<?php
require_once "../init.php";

hrms_require_department(['HR', 'Admin']);

$hr_name = $_SESSION['user_uid'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid method.");
}

$uid = $_POST['employee_id'] ?? null;
$newStatus = $_POST['new_status'] ?? null;

if (!$uid || !in_array($newStatus, ['active', 'inactive'])) {
    exit("Invalid request.");
}

if ($newStatus === 'active') {

    // Check if user already exists
    $checkStmt = $pdo->prepare("SELECT uid FROM users WHERE uid = :uid");
    $checkStmt->execute([':uid' => $uid]);

    if ($checkStmt->rowCount() === 0) {
        // New user — fetch data
        $dataStmt = $pdo->prepare("
            SELECT es.name, es.email, oi.designation, oi.department  
            FROM employee_submissions es
            JOIN offer_inputs oi ON es.uid = oi.uid
            WHERE es.uid = :uid
        ");
        $dataStmt->execute([':uid' => $uid]);
        $userData = $dataStmt->fetch(PDO::FETCH_ASSOC);

        if (!$userData) {
            header("Location: ../public/dashboard?tab=active&fail=2");
            exit;
        }

        // A random temporary password per person, shown once to HR (no shared default).
        $tempPassword = hrms_random_password();
        $defaultPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
        $_SESSION['alert'] = [
            'type' => 'info',
            'message' => 'Account created for ' . $userData['email'] . '. Temporary password: ' . $tempPassword
                . ' (shown once; share it privately and ask them to change it from Profile).',
        ];

        try {
            $insertStmt = $pdo->prepare("
                INSERT INTO users 
                    (uid, name, email, password, role, department, status, name_active)
                VALUES 
                    (:uid, :name, :email, :password, :role, :department, 'active', :hr_name)
            ");
            $insertStmt->execute([
                ':uid'        => $uid,
                ':name'       => $userData['name'],
                ':email'      => $userData['email'],
                ':password'   => $defaultPassword,
                ':role'       => $userData['designation'],
                ':department' => $userData['department'],
                ':hr_name'    => $hr_name
            ]);
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                exit("Email already exists!");
            }
            exit("Database error: " . $e->getMessage());
        }

    } else {
        // Existing user — update status
        $updateStmt = $pdo->prepare("
            UPDATE users 
            SET status = 'active', name_active = :hr_name 
            WHERE uid = :uid
        ");
        $updateStmt->execute([
            ':hr_name' => $hr_name,
            ':uid'     => $uid
        ]);
    }

} else {
    // Set inactive
    $updateStmt = $pdo->prepare("
        UPDATE users 
        SET status = 'inactive', name_inactive = :hr_name 
        WHERE uid = :uid
    ");
    $updateStmt->execute([
        ':hr_name' => $hr_name,
        ':uid'     => $uid
    ]);
}

header("Location: ../public/dashboard?tab=active&status_updated=1");
exit;
