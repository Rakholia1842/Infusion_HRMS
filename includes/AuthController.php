<?php
require_once "../init.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("
        SELECT u.*, d.id AS department_id, dg.id AS designation_id
        FROM users u
        LEFT JOIN departments d ON u.department = d.name
        LEFT JOIN designations dg ON u.role = dg.title
        WHERE u.email = ? AND u.status = 'active'
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['department'] = $user['department'];
        $_SESSION['designation'] = $user['role'];
        $_SESSION['user_uid'] = $user['uid'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['designation_id'] = $user['designation_id'];
        $_SESSION['department_id'] = $user['department_id'];


        header("Location: dashboard");
        exit;
    } else {
        header("Location: login.php?fail=1");
        exit;
    }
}
