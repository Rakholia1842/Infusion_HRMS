<?php
require_once "../init.php";


if (isset($_POST['submit_form'])) {
    $name = $_POST['emp_name'];
    $email = $_POST['emp_email'];
    $mobile = $_POST['emp_mobile'];

    // Create unique folder
    $folder = "../uploads/" . strtolower(str_replace('@', '_', $email));
    if (!file_exists($folder)) mkdir($folder, 0777, true);

    // Move uploaded files
    $id_proof_path = "$folder/id_proof.pdf";
    $edu_zip_path = "$folder/edu_docs.zip";

    move_uploaded_file($_FILES['id_proof']['tmp_name'], $id_proof_path);
    move_uploaded_file($_FILES['edu_zip']['tmp_name'], $edu_zip_path);

    // Save CSV
    $csv_file = fopen("$folder/form_data.csv", "w");
    fputcsv($csv_file, ["Name", "Email", "Mobile"]);
    fputcsv($csv_file, [$name, $email, $mobile]);
    fclose($csv_file);

    // ✅ Insert into DB
    $stmt = $pdo->prepare("INSERT INTO employee_submissions (name, email, mobile, folder_path) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $mobile, $folder]);

    // Redirect
    header("Location: ../public/submit_success.php");
    exit;
}
