<?php
require_once "../init.php";

if (!isset($_SESSION['hr_logged_in'])) {
    header("Location: hr_login.php");
    exit;
}

// Pagination setup
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
$offset = ($page - 1) * $limit;
$limit = in_array($limit, [5, 10, 25, 100]) ? $limit : 5;

$currentTab = isset($_GET['tab']) ? $_GET['tab'] : 'all';

// Fetch all submissions (Tab 1)
$totalStmt = $pdo->query("SELECT COUNT(*) FROM employee_submissions");
$totalRows = $totalStmt->fetchColumn();

$stmt1 = $pdo->query("SELECT * FROM employee_submissions ORDER BY submitted_at DESC LIMIT $limit OFFSET $offset");
$allRows = $stmt1->fetchAll(PDO::FETCH_ASSOC);

// Fetch approved (Tab 2) with join
$stmt2 = $pdo->query("
    SELECT 
        es.uid, es.name, es.email, es.mobile, es.joining_location,
        oi.start_date, oi.designation, oi.department, 
        oi.employment_type, oi.contract_tenure, oi.offer_letter_path, oi.email_status
    FROM offer_inputs oi
    JOIN employee_submissions es ON oi.uid = es.uid
    ORDER BY oi.created_at DESC
    LIMIT $limit OFFSET $offset
");
$approvedRows = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$rowsToShow = $currentTab === 'approved' ? $approvedRows : $allRows;
$totalPages = ceil($totalRows / $limit);
?>


<!DOCTYPE html>
<html>
<head>
    <title>HR Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    
</head>
<body>

<div class="text-end mb-3 me-3 mt-3">
    <a href="..\includes\logout.php" class="btn btn-outline-danger">Logout</a>
</div>

<div class="container mt-3">

<!-- notification -->
 <div class="row justify-content-md-center" style="position: absolute; left: 40%; top: 10%; z-index: 1;">

<!-- Success Alert for email sent -->
<?php if (isset($_GET['success'])): ?>
    <div class="col-md-auto alert alert-success" id="alertBox">
        ✅ Offer letter sent successfully!
    </div>

<?php elseif (isset($_GET['fail']) && $_GET['fail'] == 1): ?>
    <div class="col-md-auto alert alert-warning" id="alertBox">
        ⚠️ Invalid Employee ID!
    </div>

<?php elseif (isset($_GET['fail']) && $_GET['fail'] == 2): ?>
    <div class="col-md-auto alert alert-warning" id="alertBox">
        ⚠️ Employee or Offer Letter not found.!
    </div>

<?php elseif (isset($_GET['fail']) && $_GET['fail'] == 3): ?>
    <div class="col-md-auto alert alert-danger" id="alertBox">
        ❌ Email could not be sent. Mailer Error!
    </div>
<?php endif; ?>

<?php if (isset($_GET['success']) || isset($_GET['fail'])): ?>
    <script>
        // Hide the alert after 10 seconds (10000 milliseconds)
        setTimeout(function () {
            const alertBox = document.getElementById('alertBox');
            if (alertBox) {
                alertBox.style.display = 'none';
            }
        }, 10000);
    </script>
<?php endif; ?>

</div>


    <h2 class="mb-4">HR Dashboard</h2>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link <?= $currentTab === 'all' ? 'active' : '' ?>" href="?tab=all&limit=<?= $limit ?>">All Applications</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $currentTab === 'approved' ? 'active' : '' ?>" href="?tab=approved&limit=<?= $limit ?>">Approved Employees</a>
        </li>
    </ul>

    <!-- Limit Dropdown -->
    <form method="get" class="mb-3">
        <input type="hidden" name="tab" value="<?= htmlspecialchars($currentTab) ?>">
        <label>Show
            <select name="limit" onchange="this.form.submit()" class="form-select d-inline w-auto">
                <option value="5" <?= $limit == 5 ? 'selected' : '' ?>>5</option>
                <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
            </select> entries
        </label>
    </form>

    <!-- Table -->
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
        <?php if ($currentTab === 'approved'): ?>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Joining Location</th>
                <th>Joining Date</th>
                <th>Designation</th>
                <th>Department</th>
                <th>Employment Type</th>
                <th>Contract Tenure</th>
                <th>Offer Letter</th>
                <th>Email Status</th>
                <th>Action</th>
            </tr>
        <?php else: ?>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>DOB</th>
                <th>Joining Location</th>
                <th>Experience</th>
                <th>Family Contact</th>
                <th>Relation</th>
                <th>Status</th>
                <th>Submitted At</th>
                <th>Files</th>
                <th>Action</th>
            </tr>
        <?php endif; ?>
        </thead>

        <tbody>
        <?php foreach ($rowsToShow as $r): ?>
            <tr>
            <?php if ($currentTab === 'approved'): ?>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['mobile']) ?></td>
                <td><?= htmlspecialchars($r['joining_location']) ?></td>
                <td><?= date('d M Y', strtotime($r['start_date'])) ?></td>
                <td><?= htmlspecialchars($r['designation']) ?></td>
                <td><?= htmlspecialchars($r['department']) ?></td>
                <td><?= htmlspecialchars($r['employment_type']) ?></td>
                <td><?= htmlspecialchars($r['contract_tenure']) ?></td>
                <td>
                    <?php if (!empty($r['offer_letter_path'])): ?>
                        <a href="<?= htmlspecialchars($r['offer_letter_path']) ?>" target="_blank" class="btn btn-sm file-hover" >
                            <img src="..\assets\img\ico\pdf.svg" alt="PDF File" width="28" height="30"/>
                        </a>
                    <?php else: ?>
                        <span class="text-muted">N/A</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge bg-<?= $r['email_status'] == 'sent' ? 'success' :  'warning' ?>">
                        <?= ucfirst($r['email_status']) ?>
                    </span>
                </td>
                <td>
                    <form method="POST" action="../includes/send_offer_mail.php" class="d-inline">
                        <input type="hidden" name="employee_id" value="<?= htmlspecialchars($r['uid']) ?>">
                        <input type="hidden" name="employee_email" value="<?= htmlspecialchars($r['email']) ?>">
                        <input type="hidden" name="employee_name" value="<?= htmlspecialchars($r['name']) ?>">
                        <input type="hidden" name="offer_letter_path" value="<?= htmlspecialchars($r['offer_letter_path']) ?>">
                        <button type="submit" class="btn btn-primary mail-button">Send Mail</button>
                    </form>
                </td>
            <?php else: ?>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['mobile']) ?></td>
                <td><?= date('d M Y', strtotime($r['dob'])) ?></td>
                <td><?= htmlspecialchars($r['joining_location']) ?></td>
                <td><?= htmlspecialchars($r['experience']) ?></td>
                <td><?= htmlspecialchars($r['family_contact']) ?></td>
                <td><?= htmlspecialchars($r['family_relation']) ?></td>
                <td>
                    <span class="badge bg-<?= $r['status'] == 'approved' ? 'success' : ($r['status'] == 'rejected' ? 'danger' : ($r['status'] == 'Done' ? 'primary' : 'warning')) ?>">
                        <?= ucfirst($r['status']) ?>
                    </span>
                </td>
                <td><?= date('d M Y, h:i A', strtotime($r['submitted_at'])) ?></td>
                <td>
                    <?php
                    $files = glob($r['folder_path'] . "/*.*");
                    foreach ($files as $file):
                        $fileName = basename($file);
                        $fileId = md5($file);
                    ?>
                    

                    <a href="#" class="text-primary d-block" data-bs-toggle="modal" data-bs-target="#fileModal_<?= $fileId ?>">
                            <li><?= $fileName ?></li>
                    </a>

                        <!-- File Modal -->
                        <div class="modal fade" id="fileModal_<?= $fileId ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <?= $fileName ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <?php if (preg_match('/\.(pdf|jpg|jpeg|png)$/i', $file)): ?>
                                            <iframe src="<?= $file ?>" width="100%" height="500px"></iframe>
                                        <?php elseif (preg_match('/\.(jpg|jpeg|png)$/i', $file)): ?>
                                            <img src="<?= $file ?>" class="img-fluid w-100 h-auto" style="object-fit: contain; max-height: 90vh;" alt="<?= $fileName ?>">
                                        <?php else: ?>
                                            <p>Preview not available. <a href="<?= $file ?>" target="_blank">Download</a></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    <?php endforeach; ?>
                </td>
                <td>
                    <?php if ($r['status'] == 'pending'): ?>
                        <form method="POST" action="offerletter" class="d-inline">
                            <input type="hidden" name="employee_id" value="<?= htmlspecialchars($r['uid']) ?>">
                            <input type="hidden" name="employee_email" value="<?= htmlspecialchars($r['email']) ?>">
                            <input type="hidden" name="employee_name" value="<?= htmlspecialchars($r['name']) ?>">
                            <input type="hidden" name="joining_location" value="<?= htmlspecialchars($r['joining_location']) ?>">
                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                        </form>
                        <form action="../includes/reject_application.php" method="POST" class="d-inline">
                            <input type="hidden" name="employee_id" value="<?= htmlspecialchars($r['uid']) ?>">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Reject this application?');">Reject</button>
                        </form>
                    <?php else: ?>
                        <span class="text-muted"><?= ucfirst($r['status']) ?></span>
                    <?php endif; ?>
                </td>
            <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                    <a class="page-link" href="?tab=<?= $currentTab ?>&limit=<?= $limit ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/f8752e216a.js" crossorigin="anonymous"></script>   
</body>
</html>
