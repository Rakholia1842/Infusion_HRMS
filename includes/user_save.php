<?php
require_once "../init.php";

// Ensure only admin can access this file
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

$hr_name = $_SESSION['user_uid'];

// ADD or UPDATE User
if (isset($_POST['save_user'])) {
    $uid = isset($_POST['uid']) ? $_POST['uid'] : null;
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $status = $_POST['status'];

    // die( 'user Inputs' . 'UID' . $uid . 'name' . $name . 'email' . $email . 'password' . $password . 'role' . $designation . 'department' . $department . 'Status' . $status);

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
        $passwordToHash = !empty($password) ? $password : 'infusion123'; // Provided or default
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
    $uid = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE uid = ?");
    $stmt->execute([$uid]);

    header("Location: ../public/dashboard?tab=users&success=3");
    exit;
}
