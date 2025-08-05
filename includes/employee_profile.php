<?php

function getEmployeeProfileData($uid, $pdo) {

    
    $stmt = $pdo->prepare("
        SELECT u.name, u.email, u.status, u.department AS department, u.role AS designation,
                es.mobile, es.joining_location, 
               oi.joining_date, oi.employment_type, oi.contract_tenure, oi.offer_letter_path
        FROM users u
        LEFT JOIN employee_submissions es ON es.uid = u.uid
        LEFT JOIN offer_inputs oi ON oi.uid = u.uid
        WHERE u.uid = ?
        LIMIT 1
    ");
    $stmt->execute([$uid]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



?>