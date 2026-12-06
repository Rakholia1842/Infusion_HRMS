<?php
require_once "../init.php";

// Only Admin builds embedded forms (the menu shows "Embed Form" to Admin only).
hrms_require_department(['Admin']);

$title = trim($_POST['title'] ?? '');
$embed_url = trim($_POST['embed_url'] ?? '');
$description = trim($_POST['description'] ?? '');

// Multiple assignments
$user_ids = $_POST['user_ids'] ?? [];
$designation_ids = $_POST['response_designations'] ?? [];
$department_ids = $_POST['response_departments'] ?? [];


// json conversion
$user_ids_json = json_encode($user_ids);
$designation_ids_json = json_encode($designation_ids);
$department_ids_json = json_encode($department_ids);





if ($title && $embed_url && (!empty($user_ids) || !empty($designation_ids) || !empty($department_ids))) {
    try {

        
        $pdo->beginTransaction();

        // Insert main form
        $stmt = $pdo->prepare("INSERT INTO external_forms (title, embed_url, description, created_by) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $embed_url, $description, $_SESSION['user_uid']]);
        $form_id = $pdo->lastInsertId();

        

        // Insert target users
        if (!empty($user_ids) || !empty($designation_ids) || !empty($department_ids)) {
            $stmtUser = $pdo->prepare("INSERT INTO external_form_targets (form_id, user_id, designation_id, department_id, role_type) VALUES (?, ?, ?,?,'responder')");
                $stmtUser->execute([$form_id, $user_ids_json, $designation_ids_json, $department_ids_json]);
        }


        $pdo->commit();
        $_SESSION['success'] = "Form successfully embedded and assigned!";
        
    
    } catch (Exception $e) {
        
        $pdo->rollBack();
        $_SESSION['error'] = "Error saving form: " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "Title, Embed URL and at least one assignment (User / Designation / Department) is required.";
}

header("Location: ../public/dashboard?tab=external-form&success=6");
exit;
