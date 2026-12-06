<?php

use Dompdf\Dompdf;

if (!isset($_SESSION['user_logged_in'])) {
  header("Location: login.php");
  exit;
}

$showDownload = false;
$filename = "";

$employeeId = $_GET['uid'] ?? '';

if (!$employeeId || !preg_match('/^emp_[A-F0-9]+$/', $employeeId)) {
  header("Location: dashboard.php?tab=all&fail=invalid_uid");
  exit;
}

$stmt = $pdo->prepare("SELECT name, email, joining_location FROM employee_submissions WHERE uid = ?");
$stmt->execute([$employeeId]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

$employeeName = $data['name'] ?? '';
$email = $data['email'] ?? '';
$location = $data['joining_location'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['employment_type'])) {
  $designation = $_POST['designation'];
  $department = $_POST['department'];
  $salary = $_POST['salary'];
  $employmentType = $_POST['employment_type'];
  $startDate = $_POST['start_date'];
  $tenure = $employmentType === 'Contractual' ? "This is a contractual role, and the tenure for this position is <strong> " . htmlspecialchars((string) ($_POST['tenure'] ?? '')) . " months.</strong>, commencing from your date of joining. This employment will automatically expire at the end of the contract period unless extended in writing by mutual agreement." : "";

  
  // Fetch active template from DB
  $stmt = $pdo->prepare("SELECT html FROM offer_templates WHERE is_active = 1 ORDER BY id DESC LIMIT 1");
  $stmt->execute();
  $templateData = $stmt->fetch(PDO::FETCH_ASSOC);
  $template = $templateData['html'] ?? '';

  if (!$template) {
    die("❌ No active offer letter template found. Please contact Admin.");
  }

  $template = str_replace(
    ['[EMPLOYEE_NAME]', '[DESIGNATION]', '[DEPARTMENT]', '[SALARY]', '[EMPLOYMENT_TYPE]', '[START_DATE]', '[TENURE]', '[Location]'],
    // Values are escaped: the name and location are typed by the candidate, so raw
    // HTML here could add images or markup to the letter.
    array_merge(
      array_map(fn($v) => htmlspecialchars((string) $v), [$employeeName, $designation, $department, $salary, $employmentType, $startDate]),
      [$tenure, htmlspecialchars((string) $location)]
    ),
    $template
  );

  // No network access while rendering: allowed images are embedded first.
  $dompdf = hrms_new_pdf();
  $dompdf->loadHtml(hrms_inline_pdf_images($template));
  $dompdf->setPaper('A4', 'portrait');
  $dompdf->render();

  // The name is typed by the candidate: keep only safe characters so it cannot add "../".
  $filename = "../offers/" . $employeeId . "_" . hrms_safe_segment((string) $employeeName) . "_offer_letter.pdf";
  file_put_contents($filename, $dompdf->output());

  $showDownload = true;
}

?>

<?php if ($showDownload): ?>
  <div class="container mt-5">
    <h2 class="mb-4">✅ Offer letter generated!</h2>
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr>
          <th>Offer Letter</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr style="text-align:center;">
          <td>
            <a href="../includes/download_offer.php?file=<?php echo urlencode(basename($filename)); ?>" target="_blank">
              📄 Click to view and Download Offer Letter
            </a>
          </td>
          <td>
            <form method="POST" action="../includes/mark_offer_done.php">
              <input type="hidden" name="employeeId" value="<?php echo htmlspecialchars($employeeId); ?>">
              <input type="hidden" name="employeeName" value="<?php echo htmlspecialchars($employeeName); ?>">
              <input type="hidden" name="designation" value="<?php echo htmlspecialchars($designation); ?>">
              <input type="hidden" name="department" value="<?php echo htmlspecialchars($department); ?>">
              <input type="hidden" name="salary" value="<?php echo htmlspecialchars($salary); ?>">
              <input type="hidden" name="employmentType" value="<?php echo htmlspecialchars($employmentType); ?>">
              <input type="hidden" name="tenure" value="<?php echo htmlspecialchars($_POST['tenure'] ?? ''); ?>">
              <input type="hidden" name="startDate" value="<?php echo htmlspecialchars($startDate); ?>">
              <input type="hidden" name="filename" value="<?php echo htmlspecialchars($filename); ?>">
              <button type="submit" name="done" class="btn btn-primary">Approve Offer Letter</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<div class="container mt-5">
  <h3 class="mb-4">Employee Offer Letter Form</h3>
  <form method="POST" class="bg-white p-4 shadow rounded">
    <input type="hidden" name="employee_id" value="<?= htmlspecialchars($employeeId) ?>">
    <input type="hidden" name="employee_email" value="<?= htmlspecialchars($email) ?>">
    <input type="hidden" name="employee_name" value="<?= htmlspecialchars($employeeName) ?>">
    <input type="hidden" name="joining_location" value="<?= htmlspecialchars($location) ?>">

    <?php
    $stmt = $pdo->query("SELECT * FROM offer_letter_fields WHERE is_active = 1 ORDER BY id ASC");
    $fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="row">
      <?php foreach ($fields as $field): ?>
        <?php if (in_array($field['field_key'], ['designation', 'department'])): ?>
          <div class="col-md-6 mb-3">
            <label class="form-label"><?= htmlspecialchars($field['label']) ?></label>
            <select name="<?= htmlspecialchars((string) $field['field_key']) ?>" class="form-select" required></select>
          </div>
        <?php elseif ($field['field_key'] === 'employment_type'): ?>
          <div class="col-md-6 mb-3">
            <label class="form-label"><?= htmlspecialchars($field['label']) ?></label>
            <select name="employment_type" class="form-select" required
              onchange="document.getElementById('tenureInput').style.display = this.value == 'Contractual' ? 'block' : 'none'">
              <option value="">Select Option</option>
              <option value="Permanent">Permanent</option>
              <option value="Contractual">Contractual</option>
            </select>
          </div>
        <?php elseif ($field['field_key'] === 'tenure'): ?>
          <div class="col-md-6 mb-3" id="tenureInput" style="display:none;">
            <label class="form-label"><?= htmlspecialchars($field['label']) ?></label>
            <input type="text" name="tenure" class="form-control">
          </div>

        <?php else: ?>
          <div class="col-md-6 mb-3">
            <label class="form-label"><?= htmlspecialchars($field['label']) ?></label>
            <?php if ($field['input_type'] === 'textarea'): ?>
              <textarea name="<?= htmlspecialchars((string) $field['field_key']) ?>" class="form-control" rows="3"></textarea>
            <?php elseif ($field['input_type'] === 'select'): ?>
              <select name="<?= htmlspecialchars((string) $field['field_key']) ?>" class="form-control">
                <option value="">Select Option</option>
                <?php
                $options = array_map('trim', explode(',', $field['options']));
                foreach ($options as $option):
                  $safeOption = htmlspecialchars($option);
                  ?>
                  <option value="<?= $safeOption ?>"><?= $safeOption ?></option>
                <?php endforeach; ?>
              </select>
            <?php else: ?>
              <input type="<?= htmlspecialchars((string) $field['input_type']) ?>" name="<?= htmlspecialchars((string) $field['field_key']) ?>" class="form-control" required>
            <?php endif; ?>
          </div>
        <?php endif; ?>

      <?php endforeach; ?>
    </div>

    <button type="submit" class="btn btn-primary">Submit Form</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.querySelector('form').addEventListener('submit', function (e) {
    const employmentType = document.querySelector('[name="employment_type"]').value;
    const tenureInput = document.querySelector('[name="tenure"]');
    if (employmentType === 'Contractual') {
      if (!tenureInput.value.trim()) {
        alert('Tenure is required for Contractual employment type.');
        tenureInput.focus();
        e.preventDefault();
      }
    }
  });
</script>
</body>

</html>