<?php
require_once "../init.php";

if (isset($_POST['login'])) {
    $email = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    // At most 10 failed sign-ins per IP in 15 minutes (password guessing).
    if (!hrms_login_throttle('check')) {
        header("Location: login.php?fail=locked");
        exit;
    }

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
        session_regenerate_id(true); // new session id at sign-in (session fixation)
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['department'] = $user['department'];
        $_SESSION['designation'] = $user['role'];
        $_SESSION['user_uid'] = $user['uid'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['designation_id'] = $user['designation_id'];
        $_SESSION['department_id'] = $user['department_id'];
        hrms_login_throttle('success');

        header("Location: dashboard");
        exit;
    } else {
        hrms_login_throttle('fail');
        header("Location: login.php?fail=1");
        exit;
    }
}
