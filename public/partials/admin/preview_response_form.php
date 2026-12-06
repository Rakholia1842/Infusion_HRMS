<?php

$form_id = intval($_GET['form_id'] ?? 0);

// Fetch form metadata
$stmt = $pdo->prepare("SELECT * FROM custom_forms WHERE id = ?");
$stmt->execute([$form_id]);
$form = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$form) {
  die("Form not found.");
}

$title = htmlspecialchars($form['form_name']);
$description = htmlspecialchars($form['form_slug']);
$form_type = $form['form_type'] ?? 'normal';

// Fetch form fields
$stmt = $pdo->prepare("SELECT * FROM custom_form_fields WHERE form_id = ? ORDER BY sort_order ASC, id ASC");
$stmt->execute([$form_id]);
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Preview: <?= htmlspecialchars((string) $title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .readonly-preview input,
    .readonly-preview textarea {
      background-color: #f9f9f9 !important;
      pointer-events: none;
    }

    .correct-answer-note {
      font-size: 0.85rem;
      color: #28a745;
    }
  </style>
</head>

<body class="bg-light">
  <div class="container mt-4 mb-5">
    <div class="bg-white p-4 rounded shadow-sm">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>🧾 Preview Form: <?= htmlspecialchars((string) $title) ?></h4>
        <div>
          <a href="dashboard?tab=manage-form" class="btn btn-secondary btn-sm">← Back to Manage Forms</a>
          
        </div>
      </div>
      <p class="text-muted">Description: <?= htmlspecialchars((string) $description) ?></p>

      <form class="readonly-preview">
        <?php foreach ($fields as $field): ?>
          <?php
          // To show what is input for
          $label = htmlspecialchars($field['label']);
          // for name value in the input
          $field_key = htmlspecialchars($field['field_key']);
          // input type
          $type = $field['field_type'];
          // field is required or not
          $required = $field['is_required'] ? 'required' : '';
          // to apply option 
          $options = isset($field['options']) ? explode(',', $field['options']) : [];

          // to apply validation 
          $validation = $field['validation'] ?? '';
          // quiz answer
          $correct = $field['correct_answer'] ?? '';

          ?>

          <div class="mb-3">
            <label class="form-label"><?= htmlspecialchars((string) $label) ?>   <?= $required ? '<span class="text-danger">*</span>' : '' ?></label>

            <?php if ($type === 'text'): ?>
              <input type="text" class="form-control" name="<?= htmlspecialchars((string) $field_key) ?>" <?= $required ?> pattern="<?= $validation ?>">

            <?php elseif ($type === 'textarea'): ?>
              <textarea class="form-control" name="<?= htmlspecialchars((string) $field_key) ?>" rows="3" <?= $required ?>
                pattern="<?= $validation ?>"></textarea>

            <?php elseif ($type === 'select'): ?>
              <select name="<?= htmlspecialchars((string) $field_key) ?>" class="form-select">
                <option disabled selected>Select an option</option>
                <?php foreach ($options as $option): ?>
                  <?php $cleanOption = trim($option, " \t\n\r\0\x0B\""); ?>
                  <option value="<?= htmlspecialchars($cleanOption) ?>"><?= htmlspecialchars($cleanOption) ?></option>
                <?php endforeach; ?>
              </select>


            <?php elseif ($type === 'radio'): ?>
              <?php foreach ($options as $option): ?>
                <div>

                  <?php $cleanOption = trim($option, " \t\n\r\0\x0B\""); ?>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="<?= htmlspecialchars((string) $field_key) ?>"
                      value="<?= htmlspecialchars($cleanOption) ?>" <?= $required ?>>
                    <label class="form-check-label"><?= htmlspecialchars($cleanOption) ?></label>

                  </div>
                <?php endforeach; ?>
              </div>

            <?php elseif ($type === 'checkbox'): ?>
              <?php foreach ($options as $option): ?>
              <div class="form-check">
                <?php $cleanOption = trim($option, " \t\n\r\0\x0B\""); ?>
                <input class="form-check-input" type="checkbox" name="<?= htmlspecialchars((string) $field_key) ?>[]" value="<?= htmlspecialchars($cleanOption) ?>">
                <label class="form-check-label"><?= htmlspecialchars($cleanOption) ?></label>
              </div>
              <?php endforeach; ?>

            <?php elseif ($type === 'date'): ?>
              <input type="date" class="form-control" name="<?= htmlspecialchars((string) $field_key) ?>" <?= $required ?>>

            <?php elseif ($type === 'file'): ?>
              <input type="file" class="form-control" name="<?= htmlspecialchars((string) $field_key) ?>" <?= $required ?>>

            <?php endif; ?>

            <?php if ($form_type === 'quiz' && $correct): ?>
              <div class="correct-answer-note">✔️ Correct Answer: <strong><?= htmlspecialchars($correct) ?></strong></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </form>
    </div>
  </div>
</body>

</html>