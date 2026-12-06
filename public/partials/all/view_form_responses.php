<?php


$formId = $_GET['id'] ?? null;



if (!$formId) {
    echo "<div class='alert alert-danger'>Form ID not provided.</div>";
    return;
}

// 1. Fetch all fields of the form
$fieldStmt = $pdo->prepare("SELECT id, label, field_key, field_type FROM custom_form_fields WHERE form_id = ? ORDER BY `sort_order` ASC");
$fieldStmt->execute([$formId]);
$fields = $fieldStmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($fields)) {
    echo "<div class='alert alert-warning'>No fields found for this form.</div>";
    return;
}

// 2. Fetch all responses grouped by user
$responseStmt = $pdo->prepare("
    SELECT r.uid, u.name, u.email, r.field_id, r.response
    FROM custom_form_responses r
    JOIN users u ON r.uid = u.uid
    WHERE r.form_id = ?
    ORDER BY r.submitted_at DESC, r.uid, r.field_id
");
$responseStmt->execute([$formId]);
$responses = $responseStmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Group responses by uid
$grouped = [];
foreach ($responses as $row) {
    $grouped[$row['uid']]['user'] = ['name' => $row['name'], 'email' => $row['email']];
    $grouped[$row['uid']]['responses'][$row['field_id']] = $row['response'];
}
?>

<h5 class="mb-3">Form Responses</h5>

<?php if (!empty($grouped)): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-sm">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <?php foreach ($fields as $f): ?>
                        <th><?= htmlspecialchars($f['label']) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($grouped as $uid => $entry): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($entry['user']['name']) ?></td>
                        <td><?= htmlspecialchars($entry['user']['email']) ?></td>
                        <?php foreach ($fields as $f): ?>
                            <?php
                            $val = $entry['responses'][$f['id']] ?? '';
                            if ($f['field_type'] === 'file' && $val) {
                                $val = "<a href='" . htmlspecialchars(hrms_upload_url($val)) . "' target='_blank'>Download</a>";
                            } else {
                                // Answers are typed by users: escape them so no one can inject script.
                                $val = htmlspecialchars((string) $val);
                            }
                            ?>
                            <td><?= $val ?: '-' ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">No responses submitted yet.</div>
<?php endif; ?>
