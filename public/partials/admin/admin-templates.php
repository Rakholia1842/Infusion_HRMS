<?php

require_once "../init.php";

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login");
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
                <td><?= htmlspecialchars(ucfirst((string) $field['options'] ?? '')) ?></td>    
                <td><?= htmlspecialchars(ucfirst((string) $field['input_type'])) ?></td>
                
                <td>
                    <span class="badge bg-<?= $field['is_active'] ? 'success' : 'secondary' ?>">
                        <?= $field['is_active'] ? 'Active' : 'Inactive' ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#fieldModal"
                        data-id="<?= htmlspecialchars((string) $field['id']) ?>" 
                        data-field_key="<?= htmlspecialchars($field['field_key']) ?>"
                        data-label="<?= htmlspecialchars($field['label']) ?>" 
                        
                        data-input_type="<?= htmlspecialchars((string) $field['input_type']) ?>"
                        data-options="<?= htmlspecialchars((string) $field['options']) ?>"
                        data-is_active="<?= htmlspecialchars((string) $field['is_active']) ?>">
                        Edit
                    </button>
                    <?php if (!in_array($field['field_key'], $permanent_fields)): ?>
                        <a href="?tab=templates&delete_field=<?= htmlspecialchars((string) $field['id']) ?>" class="btn btn-sm btn-outline-danger"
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
