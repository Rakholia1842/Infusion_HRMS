<?php

// Fetch all forms (without JOIN unless necessary)
$stmt = $pdo->query("SELECT * FROM custom_forms ORDER BY created_at DESC");
$forms = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all forms (without JOIN unless necessary)
$stmtext = $pdo->query("SELECT * FROM external_forms as ef
JOIN external_form_targets as eft
ON ef.id = eft.form_id 
ORDER BY ef.created_at DESC");
$formsext = $stmtext->fetchAll(PDO::FETCH_ASSOC);


?>
<div class="container mt-5">
  <h2 class="mb-4">📄 Manage Form Templates</h2>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Form Name</th>
            <th>Type</th>
            <th>Target (Responders)</th>
            <th>Viewers</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($forms as $i => $form): ?>
            <?php
            $form_id = $form['id'];
            $designations = json_decode($form['response_designations'] ?? '[]', true);
            $departments = json_decode($form['response_departments'] ?? '[]', true);
            $viewer_designations = json_decode($form['view_designations'] ?? '[]', true);
            $viewer_departments = json_decode($form['view_departments'] ?? '[]', true);

            ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>

                    <strong><?= htmlspecialchars($form['form_name']) ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($form['form_slug']) ?></small>
                </td>

                <td><?= ucfirst($form['form_type']) ?></td>
                <td>
                    <?php if ($form['is_public'] == 1): ?>
                        <small><strong>Publicly Available:</strong> Yes</small><br>
                    <?php endif; ?>

                    <small><strong>Designations:</strong>
                        <?= $designations ? implode(', ', $designations) : '—' ?></small><br>
                    <small><strong>Departments:</strong> <?= $departments ? implode(', ', $departments) : '—' ?></small>
                </td>
                <td>
                    <small><strong>Designations:</strong>
                        <?= $viewer_designations ? implode(', ', $viewer_designations) : '—' ?></small><br>
                    <small><strong>Departments:</strong>
                        <?= $viewer_departments ? implode(', ', $viewer_departments) : '—' ?></small>
                </td>
                <td><?= $form['is_active'] ? '✅ Active' : '❌ Inactive' ?></td>
                <td>
                    <a href="dashboard?tab=preview_response_form&form_id=<?= $form_id ?>"
                        class="btn btn-sm btn-outline-primary mb-1">👁️ Preview</a>
                    <form method="POST" action="../includes/delete_form_template.php" style="display:inline;">
                        <input type="hidden" name="form_id" value="<?= $form['id'] ?>">
                        <input type="hidden" name="delete" value="delete">
                        <button type="submit" class="btn btn-outline-danger btn-sm"> 🗑️ Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<div class="container mt-5">
  <h2 class="mb-4">📄 Manage Embed Form Templates</h2>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Form Name</th>
            <th>Description</th>
            <th>Viewers</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($formsext as $i => $form): ?>
            <?php
            $form_id = $form['id'];
            $user_id = json_decode($form['user_id'] ?? '[]', true);
            $departments = json_decode($form['designation_id'] ?? '[]', true);
            $designations = json_decode($form['department_id'] ?? '[]', true);
            
            ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>

                    <strong><?= htmlspecialchars($form['title']) ?></strong><br>
                </td>

                
                <td><?= htmlspecialchars ( ucfirst($form['description'])); ?></td>
                
                <td>
                <small><strong>User:</strong>
                        <?= $user_id ? implode(', ', $user_id) : '—' ?></small><br>
                <small><strong>Designations:</strong>
                        <?= $designations ? implode(', ', $designations) : '—' ?></small><br>
                    <small><strong>Departments:</strong>
                        <?= $departments ? implode(', ', $departments) : '—' ?></small>
                </td>
                
                <td>
                    <a href="partials/admin/edit_offer_template?id=<?= $form_id ?>" class="btn btn-primary btn-sm">✏️ Edit</a>
                    <form method="POST" action="../includes/delete_extform_template.php" style="display:inline;">
                        <input type="hidden" name="form_id" value="<?= $form['id'] ?>">
                        <input type="hidden" name="delete" value="delete">
                        <button type="submit" class="btn btn-outline-danger btn-sm"> 🗑️ Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>