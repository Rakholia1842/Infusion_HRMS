<?php
session_start();
session_destroy();
header("Location: ../public/hr_login.php");
exit;