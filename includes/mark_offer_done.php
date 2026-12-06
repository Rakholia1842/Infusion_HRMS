<?php
require_once "../init.php";

hrms_require_department(['HR', 'Admin']);

$hr_name = $_SESSION['user_uid'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['employeeId'], $_POST['filename'], $_POST['employeeName'], $_POST['designation'], $_POST['department'], $_POST['salary'], $_POST['employmentType'], $_POST['tenure'], $_POST['startDate'])) {
    $employeeId = $_POST['employeeId'];
    $filename = $_POST['filename'];
    $employeeName = $_POST['employeeName'];
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];
    $employmentType = $_POST['employmentType'];
    $tenure = $_POST['tenure'];
    $startDate = $_POST['startDate'];

    // The offer file name comes from a hidden form field. Only accept a PDF that
    // really exists in offers/ and belongs to this candidate; otherwise a forged
    // path (e.g. ../config/config.local.php) would later be emailed as the "offer".
    $offerName = basename((string) $filename);
    $offerReal = realpath(__DIR__ . '/../offers/' . $offerName);
    $offersRoot = realpath(__DIR__ . '/../offers');
    if (
        !preg_match('/^[A-Za-z0-9_-]+\.pdf$/', $offerName)
        || strpos($offerName, $employeeId . '_') !== 0
        || $offerReal === false || $offersRoot === false
        || strpos($offerReal, $offersRoot . DIRECTORY_SEPARATOR) !== 0
    ) {
        header("Location: ../public/dashboard?tab=all&fail=2");
        exit;
    }
    $filename = '../offers/' . $offerName;



        // Update offer_inputs table
$stmt = $pdo->prepare("INSERT INTO offer_inputs (
    uid,  designation, department, salary, employment_type, contract_tenure, joining_date, offer_letter_path, hr_offer_name, email_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");

$stmt->execute([
    $employeeId,
    $designation,
    $department,
    $salary,
    $employmentType,
    $tenure,
    $startDate,
    $filename,
    $hr_name
]);

    // Update employee_submissions table
    $stmt = $pdo->prepare("UPDATE employee_submissions SET status = 'done' WHERE uid = :employeeId");
     $stmt->execute([
        'employeeId' => $employeeId
    ]);

    
    // Redirect to dashboard
    header("Location: ../public/dashboard?tab=approved");
    exit;
} else {
    echo "Invalid request.";
}
