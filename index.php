<?php
require_once "init.php";

if (isset($_SESSION['user_logged_in'])) {
    header("Location: public/dashboard");
    exit;
}
else    {
    header("Location: public/login");
    exit;
}

?>