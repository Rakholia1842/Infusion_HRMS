<?php


$form_id = intval($_GET['form_id']);



// Fetch form data from DB
$stmt = $pdo->prepare("SELECT * FROM custom_forms WHERE id = ?");
$stmt->execute([$form_id]);
$form = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$form) {
    die("Form not found.");
}

// Extract form data
$title = $form['form_name'];
$description = $form['form_slug']; // Adjust if needed
$submission_limit = $form['submission_limit'];
$dashboard_notify = $form['dashboard_notify'] ?? 0;
$is_embed_enabled = $form['is_embed_enabled'] ?? 0;
$form_type = $form['form_type'] ?? 'normal';

$response_designations = json_decode($form['response_designations'] ?? '[]', true);
$response_departments = json_decode($form['response_departments'] ?? '[]', true);
$viewer_designations = json_decode($form['view_designations'] ?? '[]', true);
$viewer_departments = json_decode($form['view_departments'] ?? '[]', true);
$is_public = $form['is_public'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Build Custom Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .field-card { cursor: move; }
    .badge-group > .badge { margin-right: 5px; }
  </style>
</head>
<body class="bg-light">
<div class="container mt-4 mb-5">
  <form method="POST" action="../../../includes/save_form.php" id="buildForm">
    <div class="bg-white p-4 rounded shadow-sm">
      <h4>🛠️ Build Form: <strong><?= htmlspecialchars($title); ?></strong></h4>

      <!-- Hidden Form Meta -->
      <input type="hidden" name="form_id" value="<?= $form_id ?>">
      <input type="hidden" name="title" value="<?= htmlspecialchars($title) ?>">
      <input type="hidden" name="description" value="<?= htmlspecialchars($description) ?>">
      <input type="hidden" name="submission_limit" value="<?= $submission_limit ?>">
      <input type="hidden" name="dashboard_notify" value="<?= $dashboard_notify ?>">
      <input type="hidden" name="is_embed_enabled" value="<?= $is_embed_enabled ?>">
      <input type="hidden" name="is_public" value="<?= $is_public ?>">

      <!-- Audience -->
      <?php foreach ($response_designations as $d): ?>
        <input type="hidden" name="response_designations[]" value="<?= htmlspecialchars($d) ?>">
      <?php endforeach; ?>
      <?php foreach ($response_departments as $d): ?>
        <input type="hidden" name="response_departments[]" value="<?= htmlspecialchars($d) ?>">
      <?php endforeach; ?>
      <?php foreach ($viewer_designations as $d): ?>
        <input type="hidden" name="viewer_designations[]" value="<?= htmlspecialchars($d) ?>">
      <?php endforeach; ?>
      <?php foreach ($viewer_departments as $d): ?>
        <input type="hidden" name="viewer_departments[]" value="<?= htmlspecialchars($d) ?>">
      <?php endforeach; ?>

      <!-- Preview Audience -->
      <div class="mb-4">
        <h6 class="text-primary">📤 Responders</h6>
        <?php if ($is_public): ?>
          <span class="badge bg-success">🌐 Public Access</span>
        <?php endif; ?>
        <?php if (!empty($response_designations)): ?>
          <div class="mt-2 badge-group"><strong>Designations:</strong>
            <?php foreach ($response_designations as $d): ?>
              <span class="badge bg-secondary"><?= htmlspecialchars($d) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($response_departments)): ?>
          <div class="mt-2 badge-group"><strong>Departments:</strong>
            <?php foreach ($response_departments as $d): ?>
              <span class="badge bg-secondary"><?= htmlspecialchars($d) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="mb-4">
        <h6 class="text-warning">👀 Viewers</h6>
        <?php if (!empty($viewer_designations)): ?>
          <div class="badge-group"><strong>Designations:</strong>
            <?php foreach ($viewer_designations as $d): ?>
              <span class="badge bg-warning text-dark"><?= htmlspecialchars($d) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($viewer_departments)): ?>
          <div class="mt-2 badge-group"><strong>Departments:</strong>
            <?php foreach ($viewer_departments as $d): ?>
              <span class="badge bg-warning text-dark"><?= htmlspecialchars($d) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Form Type -->
      <div class="mb-3">
        <label class="form-label">Form Type</label>
        <select class="form-select" name="form_type" id="form_type">
          <option value="normal" <?= $form_type === 'normal' ? 'selected' : '' ?>>Normal Form</option>
          <option value="quiz" <?= $form_type === 'quiz' ? 'selected' : '' ?>>Quiz Form</option>
        </select>
      </div>

      <hr>

      <!-- Dynamic Field Builder -->
      <div id="formFieldsContainer" class="sortable"></div>
      <button type="button" class="btn btn-secondary mt-3" onclick="addField()">➕ Add Field</button>

      <div class="form-check mt-3">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
        <label class="form-check-label" for="is_active">Mark form as active</label>
      </div>

      <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary">✅ Save Form</button>
      </div>
    </div>
  </form>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
let fieldIndex = 0;

// Add new field
function addField() {
  const container = document.getElementById('formFieldsContainer');
  const formType = document.getElementById('form_type').value;

  const field = document.createElement('div');
  field.classList.add('card', 'p-3', 'mb-3', 'field-card');
  field.innerHTML = `
    <div class="mb-2">
      <label>Label</label>
      <input type="text" name="fields[${fieldIndex}][label]" class="form-control" required>
    </div>
    <div class="mb-2">
      <label>field Key (with no spaces)</label>
      <input type="text" name="fields[${fieldIndex}][fields]" class="form-control" required>
    </div>
    <div class="mb-2">
      <label>Field Type</label>
      <select name="fields[${fieldIndex}][type]" class="form-select" onchange="toggleOptionsField(this, ${fieldIndex})" required>
        <option value="text">Text</option>
        <option value="textarea">Textarea</option>
        <option value="select">Dropdown</option>
        <option value="radio">Radio</option>
        <option value="checkbox">Checkbox</option>
        <option value="date">Date</option>
        <option value="file">File Upload</option>
      </select>
    </div>
    <div class="mb-3 options-container" id="options_${fieldIndex}" style="display:none;">
      <label>Enter Options (comma-separated)</label>    
      <input class="form-control" type="text" name="fields[${fieldIndex}][options]">
    </div>
    <div class="form-check mb-2">
      <input class="form-check-input" type="checkbox" name="fields[${fieldIndex}][required]" value="1" id="required_${fieldIndex}">
      <label class="form-check-label" for="required_${fieldIndex}">Required?</label>
    </div>
    <div class="mb-2">
      <label>Validation Rule (Regex)</label>
      <input type="text" name="fields[${fieldIndex}][validation]" class="form-control" placeholder="e.g. ^[A-Za-z0-9]+$">
    </div>
    <div class="mb-2 correct-answer-section" style="${formType === 'quiz' ? '' : 'display:none'}">
      <label>Correct Answer</label>
      <input type="text" name="fields[${fieldIndex}][correct_answer]" class="form-control">
    </div>
    <button type="button" class="btn btn-danger btn-sm mt-2" onclick="this.parentElement.remove()">🗑️ Remove</button>
  `;
  container.appendChild(field);
  updateCorrectAnswerSections(); // ensure quiz logic applies
  fieldIndex++;
}

// Toggle option input visibility
function toggleOptionsField(select, index) {
  const value = select.value;
  const optionsContainer = document.getElementById(`options_${index}`);
  optionsContainer.style.display = ['select', 'radio', 'checkbox'].includes(value) ? 'block' : 'none';
}

// Update correct-answer fields based on form type
function updateCorrectAnswerSections() {
  const formType = document.getElementById('form_type').value;
  const correctSections = document.querySelectorAll('.correct-answer-section');
  correctSections.forEach(section => {
    section.style.display = (formType === 'quiz') ? '' : 'none';
  });
}

document.getElementById('form_type').addEventListener('change', updateCorrectAnswerSections);

// Enable drag-and-drop
new Sortable(document.getElementById('formFieldsContainer'), {
  animation: 150,
  handle: '.field-card'
});
</script>
</body>
</html>
