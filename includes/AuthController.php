<?php
require_once "../init.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['department'] = $user['department'];
        $_SESSION['designation'] = $user['role'];
        $_SESSION['user_uid'] = $user['uid'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: dashboard");
        exit;
    } else {
        header("Location: login.php?fail=1");
        exit;
    }
}
