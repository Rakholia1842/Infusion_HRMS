<!DOCTYPE html>
<html>
<head>
    <title>Employee Onboarding</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<?php
require_once "../init.php";

if (!isset($_SESSION['hr_logged_in'])) {
    header("Location: hr_login.php");
    exit;
}

use Dompdf\Dompdf;


$showDownload = false;
$filename = "";

// Always try to fetch these if available
$employeeId = $_POST['employee_id'] ?? null;
$email = $_POST['employee_email'] ?? '';
$employeeName = $_POST['employee_name'] ?? '';
$location = $_POST['joining_location'] ?? '';
 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['employment_type'])) {
 
 
    // Input from HR form
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];
    $employmentType = $_POST['employment_type'];
    $startDate = $_POST['start_date'];
    $tenure = $_POST['employment_type'] === 'Contractual' ? "This is a contractual role, and the tenure for this position is <strong> " . $_POST['tenure'] . " months.</strong>, commencing from your date of joining. This employment will automatically expire at the end of the contract period unless extended in writing by mutual agreement." : "";




    // Load template
    $template = file_get_contents('../templates/offer_template.html');
    $template = str_replace(
        ['[EMPLOYEE_NAME]', '[DESIGNATION]', '[DEPARTMENT]', '[SALARY]', '[EMPLOYMENT_TYPE]', '[START_DATE]', '[TENURE]', '[Location]'],
        [$employeeName, $designation, $department, $salary, $employmentType, $startDate, $tenure, $location],
        $template
    );

    // Generate PDF
    $dompdf = new Dompdf();
    // ✅ Enable loading external resources (e.g. CSS, images)
    $dompdf->set_option('isRemoteEnabled', true);

    $dompdf->loadHtml($template);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    

    $filename = "../offers/" . $employeeId . "_" . preg_replace('/\s+/', '_', $employeeName) . "_offer_letter.pdf";
    file_put_contents($filename, $dompdf->output());






     $showDownload = true;
}
?>
<div class="text-end mb-3 me-3 mt-3">
    <a href="..\includes\logout.php" class="btn btn-outline-danger">Logout</a>
</div>

<?php if ($showDownload): ?>

  <div class="container mt-5">

<h2 class="mb-4">✅ Offer letter generated!</strong></h2>

<table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Offer Letter</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
       
            <tr style="text-align:center;">
                <td><a href="<?php echo $filename; ?>" target="_blank">📄 Click to view and Download Offer Letter</a></td>
                <td>
                  <form method="POST" action="../includes/mark_offer_done.php">
                    <input type="hidden" name="employeeId" value="<?php echo htmlspecialchars($employeeId); ?>">
                    <input type="hidden" name="employeeName" value="<?php echo htmlspecialchars($employeeName); ?>">
                    <input type="hidden" name="designation" value="<?php echo htmlspecialchars($designation); ?>">
                    <input type="hidden" name="department" value="<?php echo htmlspecialchars($department); ?>">
                    <input type="hidden" name="salary" value="<?php echo htmlspecialchars($salary); ?>">
                    <input type="hidden" name="employmentType" value="<?php echo htmlspecialchars($employmentType); ?>">
                    <input type="hidden" name="tenure" value="<?php echo htmlspecialchars($_POST['tenure']); ?>">
                    <input type="hidden" name="startDate" value="<?php echo htmlspecialchars($startDate); ?>">
                    <input type="hidden" name="filename" value="<?php echo htmlspecialchars($filename); ?>">
                    <button type="submit" name="done" value="✅ Done & Return to Dashboard" class="btn btn-primary">Return to Dashboard</button>
                  </form>
                </td>
             
            </tr>
        </tbody> 
        </table>  
</div>
<?php endif; ?>

<div class="container mt-5">
    <h3 class="mb-4">Employee Offer Letter Form</h3>
    
<!-- HR Input Form -->
<form method="POST" class="bg-white p-4 shadow rounded">
  <!-- default input  -->
  <input type="hidden" name="employee_id" value="<?= htmlspecialchars($employeeId) ?>">
  <input type="hidden" name="employee_email" value="<?= htmlspecialchars($email) ?>">
  <input type="hidden" name="employee_name" value="<?= htmlspecialchars($employeeName) ?>">
  <input type="hidden" name="joining_location" value="<?= htmlspecialchars($location) ?>"> 
  <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Designation</label>
              <input required type="text" name="designation" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Department</label>
              <input required type="text" name="department" class="form-control">
            </div>
  </div>
  <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Salary</label>
              <input required type="text" name="salary" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Employment Type:</label>
              <select name="employment_type" required onchange="document.getElementById('tenureInput').style.display = this.value == 'Contractual' ? 'block' : 'none'" class="form-select" required>
                    <option value="Permanent">Permanent</option>
                    <option value="Contractual">Contractual</option>
                </select>
            </div>
  </div>
  <div class="row mb-3">
            <div class="col-md-6" id="tenureInput" style="display:none;">
              <label class="form-label">Tenure (months)</label>
              <input type="text" name="tenure" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Start Date</label>
              <input required type="date" name="start_date" class="form-control">
            </div>
  </div>
  
 
  
  <button type="submit" value="Generate Offer Letter PDF" class="btn btn-primary">Submit Form</button>


</form>
</div>  

<br/>



</body>
</html>