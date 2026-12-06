<?php
require_once "../../../init.php";

// Only Admin edits offer templates (this page is opened directly, not through the dashboard).
hrms_require_department(['Admin']);

$templateId = $_GET['id'] ?? null;
$template = [
    'name' => '',
    'version' => '',
    'html' => '',
    'is_active' => 1
];

if ($templateId) {
    if (!is_numeric($templateId)) {
        die("Invalid template ID.");
    }

    $stmt = $pdo->prepare("SELECT * FROM offer_templates WHERE id = ?");
    $stmt->execute([$templateId]);
    $template = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$template) {
        die("Template not found.");
    }
}

// Fetch active offer letter fields
$fieldsStmt = $pdo->query("SELECT field_key, label FROM offer_letter_fields WHERE is_active = 1 ORDER BY id ASC");
$fields = $fieldsStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $oldVersion = $template['version'];
    $oldHtml = $template['html'];
    $newHtml = $_POST['html'];

    // Auto-increment version only if HTML changed
    if (trim($oldHtml) !== trim($newHtml)) {
        // Extract version number (e.g., "v1.2")
        if (preg_match('/v(\d+)(?:\.(\d+))?/', strtolower($oldVersion), $matches)) {
            $major = (int) $matches[1];
            $minor = isset($matches[2]) ? (int) $matches[2] : 0;
            $minor++;
            $version = "v{$major}.{$minor}";
        } else {
            $version = "v1.1"; // fallback if format unknown
        }
    } else {
        $version = $oldVersion;
    }

    $userId = $_SESSION['user_uid'] ?? null; // store from session

    $html = $_POST['html'];

    $isActive = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $pdo->prepare("SELECT id FROM offer_templates WHERE is_active = 1");
    $stmt->execute();
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    // Execute active template count check
    $stmt = $pdo->prepare("SELECT id FROM offer_templates WHERE is_active = 1");
    $stmt->execute();
    $activeCount = $stmt->rowCount();

    if (!empty($templateId) && is_numeric($templateId)) {
        if ($isActive == 1) {
            // Activate this template and deactivate others
            $pdo->beginTransaction();

            $pdo->query("UPDATE offer_templates SET is_active = 0");

            $stmt = $pdo->prepare("UPDATE offer_templates SET name = ?, version = ?, html = ?, is_active = 1, created_by = ? WHERE id = ?");
            $stmt->execute([$name, $version, $html, $userId, $templateId]);

            $pdo->commit();
        } else {
            // Check if this is the last active template
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM offer_templates WHERE is_active = 1 AND id != ?");
            $stmt->execute([$templateId]);
            $othersActive = $stmt->fetchColumn();

            if ($othersActive > 0) {
                $stmt = $pdo->prepare("UPDATE offer_templates SET name = ?, version = ?, html = ?, is_active = 0, created_by = ? WHERE id = ?");
                $stmt->execute([$name, $version, $html, $userId, $templateId]);
            } else {
                header("Location: ../../dashboard?tab=manage_offer&fail=saved");
                exit;
            }
        }
    } else {
        // Insert new template — force it to be active if no active ones exist
        if ($activeCount == 0) {
            $isActive = 1;
        }

        $stmt = $pdo->prepare("INSERT INTO offer_templates (name, version, html, is_active, created_by, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $version, $html, $isActive, $userId]);
    }








    header("Location: ../../dashboard?tab=manage_offer&success=saved");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Offer Template</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tiny.cloud/1/6ln4ur1hvipmo1f90lwbr70xjp3gnjh07f14t4bubkkpmdat/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#html_editor',
            height: 600,
            menubar: true,
            plugins: 'code preview fullscreen',
            toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright | code preview fullscreen',
        });

        function insertPlaceholder(tag) {
            tinymce.activeEditor.execCommand('mceInsertContent', false, tag);
        }
    </script>
</head>

<body class="bg-light">
    <div class="container mt-5" style="margin-bottom: 20px; ">
        <h2><?= $templateId ? "Edit" : "Create New" ?> Offer Letter Template</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Template Name</label>
                <p><strong>Current Version:</strong> <?= htmlspecialchars($template['version']) ?></p>
                <input type="text" name="name" class="form-control" required
                    value="<?= htmlspecialchars($template['name']) ?>">
            </div>



            <div class="mb-3">
                <label class="form-label">Insert Placeholder</label>
                <div>
                    <?php foreach ($fields as $field): ?>
                        <button type="button" class="btn btn-sm btn-outline-primary me-2 mb-2"
                            onclick="insertPlaceholder('[<?= htmlspecialchars(strtoupper((string) $field['field_key'])) ?>]')">
                            [<?= htmlspecialchars(strtoupper((string) $field['field_key'])) ?>]
                        </button>
                    <?php endforeach; ?>
                    <!-- Default placeholder -->
                    <button type="button" class="btn btn-sm btn-outline-primary me-2 mb-2"
                        onclick="insertPlaceholder('[<?= strtoupper('employee_email') ?>]')">
                        [<?= strtoupper('employee_email') ?>]
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary me-2 mb-2"
                        onclick="insertPlaceholder('[<?= strtoupper('employee_name') ?>]')">
                        [<?= strtoupper('employee_name') ?>]
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary me-2 mb-2"
                        onclick="insertPlaceholder('[<?= strtoupper('joining_location') ?>]')">
                        [<?= strtoupper('joining_location') ?>]
                    </button>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Template HTML</label>
                <textarea name="html" id="html_editor"><?= htmlspecialchars($template['html']) ?></textarea>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" <?= $template['is_active'] ? 'checked' : '' ?>>
                <label for="isActive" class="form-check-label">Active</label>
            </div>

            <button type="submit" class="btn btn-success">Update Template</button>
            <a href="../../dashboard?tab=manage_offer" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>

</html>