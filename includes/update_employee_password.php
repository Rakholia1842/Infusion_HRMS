<?php
require_once "../init.php";

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login");
    exit;
}

$uid = $_SESSION['user_uid'];
$newPass = $_POST['new_password'] ?? '';
$confirmPass = $_POST['confirm_password'] ?? '';

if ($newPass !== $confirmPass) {
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Passwords do not match.'];
    header("Location: ../public/dashboard?tab=profile");
    exit;
}

if (strlen($newPass) < 6) {
    $_SESSION['alert'] = ['type' => 'warning', 'message' => 'Password must be at least 6 characters.'];
    header("Location: ../public/dashboard?tab=profile");
    exit;
}

$hashed = password_hash($newPass, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE uid = ?");
$stmt->execute([$hashed, $uid]);

$_SESSION['alert'] = ['type' => 'success', 'message' => 'Password updated successfully.'];
header("Location: ../public/dashboard?tab=profile&success=1");
exit;
