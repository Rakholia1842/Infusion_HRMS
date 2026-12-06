<?php
require_once "../init.php";

hrms_require_department(['Admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_id = intval($_POST['form_id']);
    $fields = $_POST['fields'] ?? [];
    $form_type = $_POST['form_type'] ?? 'normal';
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $now = date("Y-m-d H:i:s");


    // Optional: update form type & active status in custom_forms table
    $updateForm = $pdo->prepare("UPDATE custom_forms SET form_type = ?, is_active = ? WHERE id = ?");
    $updateForm->execute([$form_type, $is_active, $form_id]);

    // Clean up old fields if you want to overwrite
    $deleteOld = $pdo->prepare("DELETE FROM custom_form_fields WHERE form_id = ?");
    $deleteOld->execute([$form_id]);

    // Insert new fields
    $insert = $pdo->prepare("INSERT INTO custom_form_fields 
        (form_id, label, field_key, field_type, is_required, options, correct_answer, validation_rules, sort_order, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $sort_order = 1;

    foreach ($fields as $field) {
        $label = trim($field['label'] ?? '');
        $filed_key = trim(string: $field['fields'] ?? '');

        $type = $field['type'] ?? '';
        $is_required = isset($field['required']) ? 1 : 0;
        $options = ''; // default

        // Handle select/radio/checkbox options if implemented later
        if (in_array($type, ['select', 'radio', 'checkbox']) && isset($field['options'])) {
            $options = json_encode($field['options']);
        }

        $correct_answer = $form_type === 'quiz' ? trim($field['correct_answer'] ?? '') : null;
        $validation_rules = trim($field['validation'] ?? '');

        $insert->execute([
            $form_id,
            $label,
            $filed_key,
            $type,
            $is_required,
            $options,
            $correct_answer,
            $validation_rules,
            $sort_order++,
            $now
        ]);
    }

    // Redirect back with success message
    header("Location: ../public/dashboard?tab=manage-form&success=1");
    exit;
} else {
    die("Invalid request.");
}
