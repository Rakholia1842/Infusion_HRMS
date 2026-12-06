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


// Fetch all users
$users = $pdo->query("SELECT uid, name, email FROM users WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);


?>

<head>

    <!-- Include jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .select2-container--default .select2-selection--multiple {
            min-height: 42px;
            border: 1px solid #ced4da;
            padding: 6px 8px;
        }

        .select2-results__option {
            padding-left: 30px;
            position: relative;
        }

        .select2-results__option::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 8px;
            width: 16px;
            height: 16px;
            border: 1px solid #aaa;
            background-color: #fff;
        }

        .select2-results__option[aria-selected=true]::before {
            content: '✔';
            color: green;
            font-size: 14px;
            line-height: 16px;
            text-align: center;
        }
    </style>

</head>

<body>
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

                        <td><?= htmlspecialchars(ucfirst((string) $form['form_type'])) ?></td>
                        <td>
                            <?php if ($form['is_public'] == 1): ?>
                                <small><strong>Publicly Available:</strong> Yes</small><br>
                            <?php endif; ?>

                            <small><strong>Designations:</strong>
                                <?= $designations ? htmlspecialchars(implode(', ', $designations)) : '—' ?></small><br>
                            <small><strong>Departments:</strong>
                                <?= $departments ? htmlspecialchars(implode(', ', $departments)) : '—' ?></small>
                        </td>
                        <td>
                            <small><strong>Designations:</strong>
                                <?= $viewer_designations ? htmlspecialchars(implode(', ', $viewer_designations)) : '—' ?></small><br>
                            <small><strong>Departments:</strong>
                                <?= $viewer_departments ? htmlspecialchars(implode(', ', $viewer_departments)) : '—' ?></small>
                        </td>
                        <td><?= $form['is_active'] ? '✅ Active' : '❌ Inactive' ?></td>
                        <td>
                            <a href="dashboard?tab=preview_response_form&form_id=<?= $form_id ?>"
                                class="btn btn-sm btn-outline-primary mb-1">👁️ Preview</a>
                            <form method="POST" action="../../includes/delete_Form_template.php" style="display:inline;">
                                <input type="hidden" name="form_id" value="<?= htmlspecialchars((string) $form['id']) ?>">
                                <input type="hidden" name="delete" value="delete">
                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Are you sure?')"> 🗑️ Delete</button>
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
                    $designations = json_decode($form['designation_id'] ?? '[]', true);
                    $departments = json_decode($form['department_id'] ?? '[]', true);
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <strong><?= htmlspecialchars($form['title']) ?></strong><br>
                        </td>

                        <td><?= htmlspecialchars(ucfirst($form['description'])); ?></td>

                        <td>
                            <small><strong>User:</strong>
                                <?= $user_id ? htmlspecialchars(implode(', ', $user_id)) : '—' ?></small><br>
                            <small><strong>Designations:</strong>
                                <?= $designations ? htmlspecialchars(implode(', ', $designations)) : '—' ?></small><br>
                            <small><strong>Departments:</strong>
                                <?= $departments ? htmlspecialchars(implode(', ', $departments)) : '—' ?></small>
                        </td>

                        <td>
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal"
                                data-bs-target="#userModal" data-formid="<?= htmlspecialchars((string) $form['id']) ?>">
                                ✏️ Edit Viewers
                            </button>
                            <form method="POST" action="../../includes/delete_extForm_template.php" style="display:inline;">
                                <input type="hidden" name="form_id" value="<?= htmlspecialchars((string) $form['id']) ?>">
                                <input type="hidden" name="delete" value="delete">
                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Are you sure?')"> 🗑️ Delete</button>
                            </form>

                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="..\includes\user_save.php" class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="uid" id="user_uid">
                    <div class="row g-3">
                        <h4>Target Audience</h4><br />

                        <!-- Multi-select Users -->
                        <div class="mb-3">
                            <label for="users" class="form-label">Users</label>
                            <select name="user_ids[]" id="users" class="select2" multiple>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?= htmlspecialchars((string) $user['uid']) ?>">
                                        <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars((string) $user['email']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="mt-2 fw-bold">Designations</label>
                                <div id="responseDesignationCheckboxContainer"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="mt-2 fw-bold">Departments</label>
                                <div id="responseDepartmentCheckboxContainer"></div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" name="save_user" type="submit">Update</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/load_dropdowns.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#users').select2({
                placeholder: "Select Users",
                closeOnSelect: false,
                width: '100%',
                templateResult: function (data) {
                    if (!data.id) return data.text;
                    const isSelected = $('#users').val()?.includes(data.id);
                    const checkbox = $('<input type="checkbox" style="margin-right: 10px;" />').prop('checked', isSelected);
                    return $('<span></span>').append(checkbox).append(data.text);
                },
                templateSelection: function (data) {
                    return data.text;
                }
            });

            // Ensure checkboxes are marked properly after selection
            $('#users').on('select2:select select2:unselect', function () {
                setTimeout(() => {
                    $('.select2-results__option[aria-selected=true] input[type="checkbox"]').prop('checked', true);
                    $('.select2-results__option[aria-selected=false] input[type="checkbox"]').prop('checked', false);
                }, 0);
            });
        });
    </script>

</body>