<?php

require_once "../init.php";

if (isset($_POST['login_hr'])) {
    $email = $_POST['hr_email'];
    $password = $_POST['hr_password'];

    // For now, hardcoded — move to DB in Phase 2
    $valid_email = "hr@infusionbi.com";
    $valid_password = "123456"; // For now, plain-text

    if ($email === $valid_email && $password === $valid_password) {
        $_SESSION['hr_logged_in'] = true;
        $_SESSION['hr_email'] = $email;
        header("Location: ../public/hr_dashboard.php");
        exit;
    } else {

        echo "Invalid credentials";
        header("Location: ../public/hr_login.php?fail=1");
    }
}
