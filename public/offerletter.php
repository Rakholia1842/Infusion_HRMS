<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>HR Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/dashboard.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex">

        <!-- Sidebar -->
        <nav id="sidebarMenu" class="sidebar d-flex flex-column flex-shrink-0 p-3 bg-white border-end">
            <a href="dashboard" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-dark text-decoration-none">
                <span class="fs-5 fw-bold">HR Panel</span>
            </a>
            <hr>
            <!-- Dynamic Sidebar -->
            <?php include 'partials/navbar.php'; ?>

        </nav>

        <!-- Content -->
        <div class="flex-grow-1">
            <!-- Navbar -->
            <nav class="navbar navbar-light bg-light border-bottom px-3">
                <span class="navbar-brand fw-bold">
                    <img src="../assets/img/logo.png" alt="Infusion Logo" width="30" height="30" class="me-2">
                    Infusion Business Intelligence
                </span>
                <a href="../includes/logout.php" class="btn btn-outline-danger">Logout</a>
            </nav>

            <!-- Main Content -->
            <main class="container-fluid p-4">
                    <?php
require_once "../init.php";

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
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
                    <button type="submit" name="done" value="✅ Done & Return to Dashboard" class="btn btn-primary">Approve Offer Letter</button>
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
               <select name="department" required class="form-select" required>
                    <option value="">Select Option</option>
                    <option value="sales">Sales</option>
                    <option value="hr">HR</option>
                    <option value="admin">Admin</option>
                </select>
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
                    <option value="">Select Option</option>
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


            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

