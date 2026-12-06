<?php
require_once "../init.php";

// Ensure only admin can access this file
if (!isset($_SESSION['user_logged_in']) || $_SESSION['department'] !== 'Admin') {
    header("Location: ../public/login.php");
    exit;
}

// ADD or UPDATE User
if (isset($_POST['save_user'])) {
    $id = isset($_POST['uid']) ? $_POST['uid'] : null;
    $role = $_POST['role'];


    // Check for required fields
    if (!$role) {
        header("Location: ../public/dashboard?tab=designations&fail=4");

        exit;
    }


    if ($id) {
        // Update Designation

        $stmt = $pdo->prepare("UPDATE designations SET title=? WHERE id=?");
        $stmt->execute([$role, $id]);

    } else {


        // lock the table if required to avoid race conditions
        $stmt = $pdo->query("SELECT MAX(id) AS max_id FROM designations FOR UPDATE");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $new_id = ($result['max_id'] ?? 0) + 1;

        // Insert
        $insert = $pdo->prepare("INSERT INTO designations (id, title) VALUES (?, ?)");
        $insert->execute([$new_id, $role]);

    }

    header("Location: ../public/dashboard?tab=designations&success=3");
    exit;
}

// DELETE User
if (isset($_GET['delete'])) {
    hrms_require_same_origin(true); // delete links must be clicked inside the app (CSRF)
    $uid = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM designations WHERE id = ?");
    $stmt->execute([$uid]);

    header("Location: ../public/dashboard?tab=designations&success=3");
    exit;
}
