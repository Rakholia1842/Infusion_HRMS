<?php

$uid = $_SESSION['user_uid'];
$designation_id = $_SESSION['designation'];
$department_id = $_SESSION['department'];


$id = $_GET['id'];

$formId = $_GET['id'] ?? null;



if (!$formId) {
    echo "Invalid form ID.";
    exit;
}

// Check access
$query = $pdo->prepare("
    SELECT cf.*
    FROM custom_forms cf
    JOIN custom_form_target_audience ta ON cf.id = ta.form_id
    WHERE cf.id = :form_id
      AND ta.role_type = 'responder'
      AND (
            ta.user_id = :uid OR
            ta.designation_id = :designation_id OR
            ta.department_id = :department_id OR
            ta.user_id IS NULL AND ta.designation_id IS NULL AND ta.department_id IS NULL
      )
");
$query->execute([
    'form_id' => $formId,
    'uid' => $uid,
    'designation_id' => $designation_id,
    'department_id' => $department_id,
]);

$form = $query->fetch(PDO::FETCH_ASSOC);

if (!$form) {
    echo "You are not authorized to access this form.";
    exit;
}


$fieldsStmt = $pdo->prepare("SELECT * FROM custom_form_fields WHERE form_id = ? ORDER BY sort_order ASC");
$fieldsStmt->execute([$formId]);
$fields = $fieldsStmt->fetchAll(PDO::FETCH_ASSOC);



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    foreach ($fields as $field) {
        $fieldId = $field['id'];
        $value = '';

        if ($field['field_type'] === 'file') {
            if (isset($_FILES["field_$fieldId"]) && $_FILES["field_$fieldId"]['error'] === 0) {
                $uploadDir = '../uploads/forms/' . $formId . '/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $filename = time() . '_' . basename($_FILES["field_$fieldId"]['name']);
                move_uploaded_file($_FILES["field_$fieldId"]['tmp_name'], $uploadDir . $filename);
                $location = $uploadDir . $filename;
                $value = $location;
            }
        } elseif ($field['field_type'] === 'checkbox') {
        // If checkbox input is not set, it means no box was checked.
        if (isset($_POST["field_$fieldId"]) && is_array($_POST["field_$fieldId"])) {
            $value = implode(', ', array_map('trim', $_POST["field_$fieldId"]));
        } else {
            $value = ''; // No boxes checked
        }
    } else {
            $value = trim($_POST["field_$fieldId"] ?? '');
        }

        $stmt = $pdo->prepare("INSERT INTO custom_form_responses (form_id, field_id, uid, response, submitted_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$formId, $fieldId, $uid, $value]);
    }

    echo "<div class='alert alert-success mt-3'>Form submitted successfully.</div>";
}


?>
<!DOCTYPE html>
<html>
<head>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <h2 class="mb-4"><?= htmlspecialchars($form['id']) ?></h2>
    <form method="post" enctype="multipart/form-data">
        <?php foreach ($fields as $field): ?>
            <div class="mb-3">
                <label class="form-label"><?= htmlspecialchars($field['label']) ?><?= $field['is_required'] ? ' *' : '' ?></label>
                <?php
                switch ($field['field_type']) {
                    case 'text':
                    case 'date':
                    case 'email':
                        echo "<input type='{$field['field_type']}' name='field_{$field['id']}' class='form-control'" . ($field['is_required'] ? ' required' : '') . ">";
                        break;
                    case 'textarea':
                        echo "<textarea name='field_{$field['id']}' class='form-control' rows='3'" . ($field['is_required'] ? ' required' : '') . "></textarea>";
                        break;
                    case 'select':
                        $options = explode(',', $field['options']);
                        
                        echo "<select name='field_{$field['id']}' class='form-select'" . ($field['is_required'] ? ' required' : '') . ">";
                        echo "<option value=''>Select</option>";
                        foreach ($options as $opt) {
                            $opt = trim($opt, " \t\n\r\0\x0B\"");
                            echo "<option value='" . trim($opt) . "'>" . trim($opt) . "</option>";
                        }
                        echo "</select>";
                        break;
                     case 'radio':
        $options = explode(',', $field['options']);
        foreach ($options as $opt) {
            $opt = trim($opt, " \t\n\r\0\x0B\"");
            echo '<div class="form-check">';
            echo '<input class="form-check-input" type="radio" name="field_' . $field['id'] . '" value="' . htmlspecialchars($opt) . '"' . ($field['is_required'] ? ' required' : '') . '>';
            echo '<label class="form-check-label">' . htmlspecialchars($opt) . '</label>';
            echo '</div>';
        }
        break;

    case 'checkbox':
        $options = explode(',', $field['options']);
        foreach ($options as $opt) {
            $opt = trim($opt, " \t\n\r\0\x0B\"");
            echo '<div class="form-check">';
            echo '<input class="form-check-input" type="checkbox" name="field_' . $field['id'] . '[]" value="' . htmlspecialchars($opt) . '"' . ($field['is_required'] ? ' required' : '') . '>';
            echo '<label class="form-check-label">' . htmlspecialchars($opt) . '</label>';
            echo '</div>';
        }
        break;
                    case 'file':
                        echo "<input type='file' name='field_{$field['id']}' class='form-control'" . ($field['is_required'] ? ' required' : '') . ">";
                        break;
                }
                ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </form>
</body>
</html>
