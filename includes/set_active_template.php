<?php
require_once "../init.php";

if (!isset($_SESSION['user_logged_in']) || $_SESSION['department'] !== 'Admin') {
    header("Location: ../index.php");
    exit;
}


// this is for delete the template 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['template_id']) && isset($_POST['delete'])) {
    // Sanitize and validate input
    $templateId = filter_var($_POST['template_id'], FILTER_VALIDATE_INT);

    if ($templateId === false || $templateId <= 0) {
        die("Invalid template ID.");
    }

    // Optional: Check if template exists before deleting (recommended for safety)
    $checkStmt = $pdo->prepare("SELECT id FROM offer_templates WHERE id = ?");
    $checkStmt->execute([$templateId]);

    if ($checkStmt->rowCount() === 0) {
        die("Template not found.");
    }

    // Perform deletion
    $stmt = $pdo->prepare("DELETE FROM offer_templates WHERE id = ?");
    $stmt->execute([$templateId]);

    // Redirect with success message
    header("Location: ../public/dashboard.php?tab=manage_offer&success=deleted");
    exit;
}


// this is to activatethe template 
elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['template_id'])) {
    $templateId = $_POST['template_id'];

    if (!is_numeric($templateId)) {
        die("Invalid template ID.");
    }

    // Deactivate all
    $pdo->query("UPDATE offer_templates SET is_active = 0");

    // Activate selected
    $stmt = $pdo->prepare("UPDATE offer_templates SET is_active = 1 WHERE id = ?");
    $stmt->execute([$templateId]);

    header("Location: ../public/dashboard?tab=manage_offer&success=activated");
    exit;
} else {
    die("Invalid request.");
}
