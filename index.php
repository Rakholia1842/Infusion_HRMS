<?php
require_once "init.php";

if (isset($_SESSION['hr_logged_in'])) {
    header("Location: public/dashboard");
    exit;
}
else    {
    header("Location: public/login");
    exit;
}

?>