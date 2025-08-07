<?php
$host = "localhost";
$db = "u751402991_HRMS";
$user = "u751402991_root";
$pass = "1254@Asdxz";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}