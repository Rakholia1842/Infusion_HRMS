<?php

require_once "../init.php";


if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login");
    exit;
}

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

// Delete
if (isset($_GET['delete_field'])) {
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

// Fetch fields
$stmt = $pdo->query("SELECT * FROM offer_letter_fields ORDER BY id DESC");
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Offer Letter Fields</h2>
    <div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#fieldModal">
            <i class="fas fa-plus me-1"></i> Add Field
        </button>
    </div>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Label Name</th>
            <th>Field Name</th>
            <th>options</th>
            <th>Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($fields as $i => $field): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($field['label']) ?></td>
                <td><?= htmlspecialchars($field['field_key']) ?></td>
                <td><?= ucfirst($field['options'] ?? '') ?></td>    
                <td><?= ucfirst($field['input_type']) ?></td>
                
                <td>
                    <span class="badge bg-<?= $field['is_active'] ? 'success' : 'secondary' ?>">
                        <?= $field['is_active'] ? 'Active' : 'Inactive' ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#fieldModal"
                        data-id="<?= $field['id'] ?>" 
                        data-field_key="<?= htmlspecialchars($field['field_key']) ?>"
                        data-label="<?= htmlspecialchars($field['label']) ?>" 
                        
                        data-input_type="<?= $field['input_type'] ?>"
                        data-options="<?= $field['options'] ?>"
                        data-is_active="<?= $field['is_active'] ?>">
                        Edit
                    </button>
                    <?php if (!in_array($field['field_key'], $permanent_fields)): ?>
                        <a href="?tab=templates&delete_field=<?= $field['id'] ?>" class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Are you sure?')">Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal -->
<div class="modal fade" id="fieldModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="post">
            <div class="modal-header">
                <h5 class="modal-title">Add Field</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="field_id" id="field_id">
                <div class="mb-3">
                    <label>Field Key (no spaces)</label>
                    <input name="field_key" id="field_key" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Label</label>
                    <input name="label" id="label" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Type</label>
                    <select name="input_type" id="input_type"  onchange="document.getElementById('tenureInput').style.display = this.value == 'select' ? 'block' : 'none'" class="form-select" required>
                        <option value="text">Text</option>
                        <option value="number">Number</option>
                        <option value="date">Date</option>
                        <option value="textarea">Textarea</option>
                        <option value="select">Select</option>
                    </select>
                </div>
                <div class="mb-3" id="tenureInput" style="display:none;">
                <label >Enter Option</label>    
                <input class="form-control" type="text" name="options" id="options">
                    
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active">
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" type="submit" name="save_field">Save</button>
                <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
            </div>
        </form>
    </div>
</div>


<!-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('fieldModal');
        const tenureInput = document.getElementById('tenureInput');
        const inputTypeSelect = document.getElementById('input_type');

        // Function to toggle options input visibility
        function toggleOptionsField(value) {
            tenureInput.style.display = value === 'select' ? 'block' : 'none';
        }

        inputTypeSelect.addEventListener('change', function () {
            toggleOptionsField(this.value);
        });

        modal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const fieldKey = btn.getAttribute('data-field_key');
            modal.querySelector('.modal-title').innerText = btn.getAttribute('data-id') ? 'Edit Field' : 'Add Field';
            modal.querySelector('#field_id').value = btn.getAttribute('data-id') || '';
            modal.querySelector('#field_key').value = fieldKey || '';
            modal.querySelector('#field_key').readOnly = <?= json_encode($permanent_fields) ?>.includes(fieldKey);
            modal.querySelector('#label').value = btn.getAttribute('data-label') || '';
            const inputType = btn.getAttribute('data-input_type') || 'text';
            inputTypeSelect.value = inputType;
            toggleOptionsField(inputType); // ✅ trigger options visibility on modal open

            modal.querySelector('#options').value = btn.getAttribute('data-options') || '';
            modal.querySelector('#is_active').checked = btn.getAttribute('data-is_active') === '1';
        });
    });
</script> -->

<!-- <script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('fieldModal');
    const tenureInput = document.getElementById('tenureInput');
    const inputTypeSelect = document.getElementById('input_type');

    const fieldKeyGroup = document.getElementById('field_key').closest('.mb-3');
    const inputTypeGroup = document.getElementById('input_type').closest('.mb-3');
    const optionsGroup = document.getElementById('tenureInput');

    // Permanent fields from PHP
    const permanentFields = <?= json_encode($permanent_fields) ?>;

    // Show/hide options field
    function toggleOptionsField(value) {
        optionsGroup.style.display = value === 'select' ? 'block' : 'none';
    }

    // Show/hide logic when modal opens
    modal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const fieldKey = btn.getAttribute('data-field_key') || '';
        const isPermanent = permanentFields.includes(fieldKey);

        modal.querySelector('.modal-title').innerText = btn.getAttribute('data-id') ? 'Edit Field' : 'Add Field';
        modal.querySelector('#field_id').value = btn.getAttribute('data-id') || '';
        modal.querySelector('#field_key').value = fieldKey;
        modal.querySelector('#label').value = btn.getAttribute('data-label') || '';
        modal.querySelector('#field_key').readOnly = isPermanent;

        const inputType = btn.getAttribute('data-input_type') || 'text';
        inputTypeSelect.value = inputType;
        modal.querySelector('#options').value = btn.getAttribute('data-options') || '';
        modal.querySelector('#is_active').checked = btn.getAttribute('data-is_active') === '1';

        toggleOptionsField(inputType);

        // Hide fields if permanent
        fieldKeyGroup.style.display = isPermanent ? 'none' : 'block';
        inputTypeGroup.style.display = isPermanent ? 'none' : 'block';
        optionsGroup.style.display = isPermanent ? 'none' : (inputType === 'select' ? 'block' : 'none');
    });

    // Handle change to input type dynamically
    inputTypeSelect.addEventListener('change', function () {
        toggleOptionsField(this.value);
    });
});
</script> -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('fieldModal');
    const tenureInput = document.getElementById('tenureInput');
    const inputTypeSelect = document.getElementById('input_type');

    const fieldKeyGroup = document.getElementById('field_key').closest('.mb-3');
    const inputTypeGroup = document.getElementById('input_type').closest('.mb-3');
    const optionsGroup = document.getElementById('tenureInput');
    const activeGroup = document.getElementById('is_active').closest('.form-check');

    // Permanent fields from PHP
    const permanentFields = <?= json_encode($permanent_fields) ?>;

    // Show/hide options field
    function toggleOptionsField(value) {
        optionsGroup.style.display = value === 'select' ? 'block' : 'none';
    }

    modal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const fieldKey = btn.getAttribute('data-field_key') || '';
        const isPermanent = permanentFields.includes(fieldKey);

        modal.querySelector('.modal-title').innerText = btn.getAttribute('data-id') ? 'Edit Field' : 'Add Field';
        modal.querySelector('#field_id').value = btn.getAttribute('data-id') || '';
        modal.querySelector('#field_key').value = fieldKey;
        modal.querySelector('#field_key').readOnly = isPermanent;

        modal.querySelector('#label').value = btn.getAttribute('data-label') || '';
        const inputType = btn.getAttribute('data-input_type') || 'text';
        inputTypeSelect.value = inputType;
        modal.querySelector('#options').value = btn.getAttribute('data-options') || '';
        modal.querySelector('#is_active').checked = btn.getAttribute('data-is_active') === '1';

        toggleOptionsField(inputType);

        // Hide fields for permanent ones
        fieldKeyGroup.style.display = isPermanent ? 'none' : 'block';
        inputTypeGroup.style.display = isPermanent ? 'none' : 'block';
        optionsGroup.style.display = isPermanent ? 'none' : (inputType === 'select' ? 'block' : 'none');
        activeGroup.style.display = isPermanent ? 'none' : 'block';
    });

    inputTypeSelect.addEventListener('change', function () {
        toggleOptionsField(this.value);
    });
});
</script>
