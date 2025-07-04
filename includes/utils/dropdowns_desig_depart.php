<?php
require_once "../init.php";


function getDesignations($pdo) {
    $stmt = $pdo->query("SELECT title FROM designations ORDER BY title ASC");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getDepartments($pdo) {
    $stmt = $pdo->query("SELECT name FROM departments ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}



?>