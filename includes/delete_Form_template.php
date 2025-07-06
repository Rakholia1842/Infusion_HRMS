<?php
require_once "../init.php";

if (!isset($_SESSION['user_logged_in']) || $_SESSION['department'] !== 'Admin') {
    header("Location: ../index.php");
    exit;
}


// this is for delete the template 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_id']) && isset($_POST['delete'])) {
    // Sanitize and validate input
    $formID = filter_var($_POST['form_id'], FILTER_VALIDATE_INT);

    if ($formID === false || $formID <= 0) {
        die("Invalid template ID.");
    }

    // Optional: Check if template exists before deleting (recommended for safety)
    $checkStmt = $pdo->prepare("SELECT id FROM custom_forms WHERE id = ?");
    $checkStmt->execute([$formID]);

    if ($checkStmt->rowCount() === 0) {
        die("Template not found.");
    }


    // First delete related form fields
    $stmt1 = $pdo->prepare("DELETE FROM custom_form_fields WHERE form_id = ?");
    $stmt1->execute([$formID]);

    // Then delete the main form
    $stmt2 = $pdo->prepare("DELETE FROM custom_forms WHERE id = ?");
    $stmt2->execute([$formID]);

    

    // Redirect with success message
    header("Location: ../public/dashboard?tab=manage-form&success=deleted");
    exit;
}
// this is to activatethe template 
elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_id'])) {
    $formID = $_POST['form_id'];

    if (!is_numeric($formID)) {
        die("Invalid template ID.");
    }

    // Deactivate all
    $pdo->query("UPDATE offer_templates SET is_active = 0");

    // Activate selected
    $stmt = $pdo->prepare("UPDATE offer_templates SET is_active = 1 WHERE id = ?");
    $stmt->execute([$formID]);

    header("Location: ../public/dashboard?tab=manage_forms&success=activated");
    exit;
} else {
    die("Invalid request.");
}
