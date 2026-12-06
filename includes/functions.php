<?php
// onboarding-form.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_token'])) {
    hrms_require_department(['HR']);
    $form_name = $_POST['form_name'];
    $form_time = $_POST['form_time'];
    $email = $_POST['candidate_email'] ?? '';
    $token = bin2hex(random_bytes(16));
    $issued_at = date('Y-m-d H:i:s');
    $expires_at = date('Y-m-d H:i:s', strtotime('+' . $form_time . ' hours'));
    $stmt = $pdo->prepare("INSERT INTO onboarding_tokens (form_name, token, issued_to_email, issued_at, expires_at) VALUES (:form_name, :token, :email, :issued_at, :expires_at)");
    $stmt->execute([
        ':form_name' => $form_name,
        ':token' => $token,
        ':email' => $email,
        ':issued_at' => $issued_at,
        ':expires_at' => $expires_at
    ]);
    // Redirect to prevent form resubmission
    header("Location: dashboard?tab=createform&success=2");
    exit;
}

// admin-templates.php


// Define permanent fields that cannot be deleted or renamed

$permanent_fields = [
    'designation',
    'department',
    'salary',
    'employment_type',
    'tenure',
    'start_date'
];

// Insert permanent fields if not already present
foreach ($permanent_fields as $field_key) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM offer_letter_fields WHERE field_key = ?");
    $stmt->execute([$field_key]);
    if ($stmt->fetchColumn() == 0) {
        $label = ucfirst(str_replace('_', ' ', $field_key));
        $input_type = $field_key === 'start_date' ? 'date' : 'text';
        
        $pdo->prepare("INSERT INTO offer_letter_fields (field_key, label, input_type, is_required, is_active) VALUES (?, ?, ?, 1, 1)")
            ->execute([$field_key, $label, $input_type]);
    }
}



    // Handle insert/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_field'])) {
    hrms_require_department(['Admin']);
    $field_key = $_POST['field_key'];
    $label = $_POST['label'];
    $input_type = $_POST['input_type'];
    $options = $_POST['options'] ?? '';
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $id = $_POST['field_id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("SELECT field_key FROM offer_letter_fields WHERE id = ?");
        $stmt->execute([$id]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if (in_array($existing['field_key'], $permanent_fields)) {
            $stmt = $pdo->prepare("UPDATE offer_letter_fields SET label=? WHERE id=?");
            $stmt->execute([$label, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE offer_letter_fields SET field_key=?, label=?, input_type=?, options=?, is_active=? WHERE id=?");
            $stmt->execute([$field_key, $label, $input_type, $options, $is_active, $id]);
        }
    } else {
        if (!in_array($field_key, $permanent_fields)) {
            $stmt = $pdo->prepare("INSERT INTO offer_letter_fields (field_key, label, input_type, options, is_required, is_active) VALUES (?, ?, ?, ?, 0, ?)");
            $stmt->execute([$field_key, $label, $input_type, $options, $is_active]);
        }
    }
    header("Location: dashboard?tab=templates");
    exit;
}

// admin-templates.php
    // Delete
if (isset($_GET['delete_field'])) {
    hrms_require_same_origin(true); // delete links must be clicked inside the app (CSRF)
    hrms_require_department(['Admin']);
    $id = (int) $_GET['delete_field'];
    $stmt = $pdo->prepare("SELECT field_key FROM offer_letter_fields WHERE id = ?");
    $stmt->execute([$id]);
    $field = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($field && !in_array($field['field_key'], $permanent_fields)) {
        $pdo->prepare("DELETE FROM offer_letter_fields WHERE id = ?")->execute([$id]);
    }
    header("Location: dashboard?tab=templates");
    exit;
}






?>