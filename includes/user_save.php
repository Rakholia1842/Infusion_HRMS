<?php
require_once "../init.php";

// Only the Admin department may create, edit or delete users.
// (The old check was inverted: it blocked designation "Admin" and let anyone else in.)
hrms_require_department(['Admin']);

$hr_name = $_SESSION['user_uid'];

// ADD or UPDATE User
if (isset($_POST['save_user'])) {
    $uid = isset($_POST['uid']) ? $_POST['uid'] : null;
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);


    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $status = $_POST['status'];



    // Check for required fields
    if (!$name || !$email || !$designation || !$department || !$status || (!$uid && !$password)) {
        header("Location: ../public/dashboard?tab=users&fail=4");

        exit;
    }

    if ($uid) {
        // Editing existing user
        if (!empty($password)) {
            // Case 2: Password is provided → hash it
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            
        } else {
            // Case 1: Password is not provided → do not change
            $passwordHash = null;
        }
    } else {
        // Creating new user
        // Provided, or a random temporary one shown once to the admin (no shared default).
        $passwordToHash = !empty($password) ? $password : hrms_random_password();
        if (empty($password)) {
            $_SESSION['alert'] = [
                'type' => 'info',
                'message' => 'Temporary password for ' . $email . ': ' . $passwordToHash
                    . ' (shown once; ask them to change it from Profile).',
            ];
        }
        $passwordHash = password_hash($passwordToHash, PASSWORD_DEFAULT);
    }


    if ($uid) {
        // Update user
        if ($passwordHash) {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=?, role=?, department=?, status=? WHERE uid=?");
            $stmt->execute([$name, $email, $passwordHash, $designation, $department, $status, $uid]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, role=?, department=?, status=? WHERE uid=?");
            $stmt->execute([$name, $email, $designation, $department, $status, $uid]);
        }
    } else {
        // Generate random uid
        $uid = 'emp_' . bin2hex(random_bytes(4));

        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (uid, name, email, password, role, department, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$uid, $name, $email, $passwordHash, $designation, $department, $status]);
    }

    header("Location: ../public/dashboard?tab=users&success=3");
    exit;
}

// DELETE User
if (isset($_GET['delete'])) {
    hrms_require_same_origin(true); // delete links must be clicked inside the app (CSRF)
    $uid = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE uid = ?");
    $stmt->execute([$uid]);

    header("Location: ../public/dashboard?tab=users&success=3");
    exit;
}
