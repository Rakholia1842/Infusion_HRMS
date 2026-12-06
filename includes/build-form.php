<?php
require_once "../init.php";

hrms_require_department(['Admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $submission_limit = $_POST['submission_limit'] ?? 'single';
    $dashboard_notify = isset($_POST['dashboard_notify']) ? (int)$_POST['dashboard_notify'] : 0;
    $is_embed_enabled = isset($_POST['is_embed_enabled']) ? (int)$_POST['is_embed_enabled'] : 0;

    $response_designations = $_POST['response_designations'] ?? [];
    $response_departments = $_POST['response_departments'] ?? [];
    $viewer_designations = $_POST['viewer_designations'] ?? [];
    $viewer_departments = $_POST['viewer_departments'] ?? [];

    $response_roles = $_POST['response_roles'] ?? [];
    $is_public = in_array("1", $response_roles) ? 1 : 0;

    // Convert arrays to JSON
    $response_designations_json = json_encode($response_designations);
    $response_departments_json = json_encode($response_departments);
    $viewer_designations_json = json_encode($viewer_designations);
    $viewer_departments_json = json_encode($viewer_departments);

    $created_by = $_SESSION['admin_id'] ?? 0;

    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    try {
        $stmt = $pdo->prepare("INSERT INTO custom_forms 
            (form_name, form_slug, description, submission_limit, can_submit_multiple, is_active, created_by, 
            is_public, response_designations, response_departments, view_designations, view_departments) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $title,
            $slug,
            $description,
            $submission_limit,
            $submission_limit === 'multiple' ? 1 : 0,
            1,
            $created_by,
            $is_public,
            $response_designations_json,
            $response_departments_json,
            $viewer_designations_json,
            $viewer_departments_json
        ]);

        $form_id = $pdo->lastInsertId();

        // Redirect to form builder
        header("Location: ../public/dashboard?tab=build-form&form_id=$form_id");
        exit;

    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
