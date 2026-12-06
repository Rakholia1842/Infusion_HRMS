<?php
require_once "init.php";
$successMsg = "";
$errorMsg = "";



$slug = $_GET['slug'] ?? '';




if (!$slug) {
    echo "Invalid link.";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM custom_forms WHERE form_slug = ? AND is_public = 1 AND is_active = 1");
$stmt->execute([$slug]);
$form = $stmt->fetch(PDO::FETCH_ASSOC);



if (!$form) {
    echo "Form not found or not public.";
    exit;
}

$formId = $form['id'] ?? ' ';


$fieldsStmt = $pdo->prepare("SELECT * FROM custom_form_fields WHERE form_id = ? ORDER BY sort_order ASC");
$fieldsStmt->execute([$form['id']]);
$fields = $fieldsStmt->fetchAll(PDO::FETCH_ASSOC);



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    foreach ($fields as $field) {
        $pid = 'pub_' . strtoupper(bin2hex(random_bytes(length: 4))) . time(); // Generate random uid
        $fieldId = $field['id'];
        $value = '';

        if ($field['field_type'] === 'file') {
            // This file sits at the project root, so save under __DIR__/uploads (the old
            // '../uploads/' wrote outside the app). The stored path keeps the
            // '../uploads/...' form the dashboard pages use.
            $saved = hrms_save_upload($_FILES["field_$fieldId"] ?? null, __DIR__ . '/uploads/forms/' . (int) $formId);
            $value = $saved !== '' ? '../uploads/forms/' . (int) $formId . '/' . basename($saved) : '';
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

        $stmt = $pdo->prepare("INSERT INTO custom_form_responses_public (form_id, field_id, pid, response, submitted_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$formId, $fieldId, $pid, $value]);
    }

    $successMsg = "Form submitted successfully!";
    if ($uploadErrors = hrms_upload_errors()) {
        $successMsg .= ' Some files were not saved: ' . htmlspecialchars(implode(' ', $uploadErrors));
    }

    echo "<div class='alert alert-success mt-3'>Form submitted successfully.</div>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title><?= htmlspecialchars($form['form_name']) ?> - Public Form</title>
    <link rel="stylesheet" href="your-styles.css">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4"><?= htmlspecialchars($form['form_name']) ?> Form</h3>
   <!-- input submit message  -->
    <div class="row justify-content-md-center" style="position: absolute; left: 40%; top: 10%; z-index: 1;">
    <?php if ($successMsg): 
        echo '<div id = "inputalert" class="alert alert-success">' . $successMsg  . '</div>';
    endif; ?>
    </div>
     <?php if ($successMsg): ?>
     <script>
        // Hide the alert after 10 seconds (10000 milliseconds)
        setTimeout(function () {
            const alertBox = document.getElementById('inputalert');
            if (alertBox) {
                alertBox.style.display = 'none';
            }
        }, 10000);
    </script>
    <?php endif; ?>
    
    <form method="post" enctype="multipart/form-data">
<div class="row mb-3">
        <?php foreach ($fields as $field): ?>

            
                <div class="col-md-6">
                <label
                    class="form-label"><?= htmlspecialchars($field['label']) ?><?= $field['is_required'] ? ' *' : '' ?></label>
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
                            echo '<div class="form-check ">';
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
        </div>
        <div class="col-md-12 text-end mt-4">
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</body>

</html>