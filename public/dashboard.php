<?php
require_once "../init.php";
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login");
    exit;
}
$role = $_SESSION['department'] ?? '';
$allowedTabs = [
    'Admin' => ['users', 'departments', 'designations', 'templates', 'manage_offer', 'create-form', 'build-form', 'manage-form', 'preview_response_form', 'customform', 'viewform', 'profile', 'external-form', 'view_external-form'],
    'HR' => ['all', 'approved', 'active', 'createform', 'create_offer', 'customform', 'viewform', 'profile', 'view_external-form'],
    'Sales' => ['profile', 'offerletter', 'customform', 'viewform', 'view_external-form']
];
// Define default tab for each role
$defaultTabs = [
    'Admin' => 'users',
    'HR' => 'all',
    'Sales' => 'profile'
];
// Determine current tab from URL or set default based on role
$currentTab = $_GET['tab'] ?? ($defaultTabs[$role] ?? '');
if (!in_array($currentTab, $allowedTabs[$role] ?? [])) {
    header("Location: dashboard.php?tab=unauthorized");
    exit;
}
// Pagination & Data Fetching Logic (Same as you already have)
// Sanitize and validate limit and page from GET
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
$limit = in_array($limit, [5, 10, 25, 100]) ? $limit : 5;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $limit;
// Count total rows for pagination
$totalStmt1 = $pdo->query("SELECT COUNT(*) 
    FROM offer_inputs oi
    JOIN employee_submissions es ON oi.uid = es.uid
    LEFT JOIN users us ON es.uid = us.uid");
$totalRows1 = $totalStmt1->fetchColumn();
$totalStmt = $pdo->query("SELECT COUNT(*) FROM employee_submissions");
$totalRows = $totalStmt->fetchColumn();
$stmt1 = $pdo->query("SELECT * FROM employee_submissions ORDER BY (status = 'pending') DESC, submitted_at DESC LIMIT $limit OFFSET $offset");
$allRows = $stmt1->fetchAll(PDO::FETCH_ASSOC);
$stmt2 = $pdo->query("
    SELECT es.uid, es.name, es.email, es.mobile, es.joining_location,
           oi.joining_date, oi.designation, oi.department,
           oi.employment_type, oi.contract_tenure, oi.offer_letter_path, oi.email_status, us.status
    FROM offer_inputs oi
    JOIN employee_submissions es ON oi.uid = es.uid
    LEFT JOIN users us ON es.uid = us.uid
    ORDER BY (oi.email_status = 'pending') DESC, (us.status = 'inactive' OR us.status IS NULL) DESC, oi.created_at DESC
    LIMIT $limit OFFSET $offset
");
$approvedRows = $stmt2->fetchAll(PDO::FETCH_ASSOC);
if ($currentTab === 'approved') {
    $rowsToShow = $approvedRows;
    $totalPages = ceil($totalRows1 / $limit);
} elseif ($currentTab === 'active') {
    $rowsToShow = $approvedRows;
    $totalPages = ceil($totalRows1 / $limit);
} elseif ($currentTab === 'createform') {
    $rowsToShow = []; // <--- prevents the warning
    $totalPages = ceil($totalRows1 / $limit);
} else {
    $rowsToShow = $allRows;
    $totalPages = ceil($totalRows / $limit);
}

// onboarding-form.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_token'])) {
    $form_name = $_POST['form_name'];
    $form_time = $_POST['form_time'];
    $email = $_POST['candidate_email'] ?? '';
    $token = bin2hex(random_bytes(16));
    $issued_at = date('Y-m-d H:i:s');
    $expires_at = date('Y-m-d H:i:s', strtotime('+' . $form_time . ' hours'));
    $stmt = $pdo->prepare("INSERT INTO onboarding_tokens (form_name, token, issued_to_email, issued_at, expires_at) VALUES (:form_name, :token, :email, :issued_at, :expires_at)");
    $stmt->execute([
        ':form_name' => $form_name,
        ':token' => $token,
        ':email' => $email,
        ':issued_at' => $issued_at,
        ':expires_at' => $expires_at
    ]);
    // Redirect to prevent form resubmission
    header("Location: dashboard?tab=createform&success=2");
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $_SESSION['department']; ?> Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/dashboard.css" rel="stylesheet">
    <!-- Include jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav id="sidebarMenu" class="sidebar d-flex flex-column flex-shrink-0 p-3 bg-white border-end">
            <a href="dashboard"
                class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-dark text-decoration-none">
                <span class="fs-5 fw-bold"><?php echo $_SESSION['department']; ?> Dashboard</span>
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
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="userDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-user"></i> &nbsp;
                        <?php echo ucwords(htmlspecialchars($_SESSION['user_name'] ?? 'User')); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="dashboard?tab=profile">Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="../includes/logout.php">Logout</a></li>
                    </ul>
                </div>
            </nav>
            <!-- Main Content -->
            <main class="container-fluid p-4">
                <!-- Dynamic alerts -->
                <?php include 'partials/alerts.php'; ?>
                <?php
                switch ($currentTab) {
                    case 'create_offer':
                        include 'partials/hr/offerletter.php';
                        break;
                    case 'createform':
                        include 'partials/hr/onboarding-form.php';
                        break;
                    case 'users':
                        include 'partials/admin/admin-users.php';
                        break;
                    case 'departments':
                        include 'partials/admin/admin-departments.php';
                        break;
                    case 'designations':
                        include 'partials/admin/admin-designations.php';
                        break;
                    case 'templates':
                        include 'partials/admin/admin-templates.php';
                        break;
                    case 'manage_offer':
                        include 'partials/admin/manage_offer_template.php';
                        break;
                    case 'create-form':
                        include 'partials/admin/create-form.php';
                        break;
                    case 'build-form':
                        include 'partials/admin/form-builder.php';
                        break;
                    case 'manage-form':
                        include 'partials/admin/manage_forms.php';
                        break;
                    case 'preview_response_form':
                        include 'partials/admin/preview_response_form.php';
                        break;
                    case 'external-form':
                        include 'partials/admin/external_form.php';
                        break;
                    case 'profile':
                        include 'partials/employee/employee-profile.php';
                        break;
                    case 'offerletter':
                        include 'partials/employee/employee-offerletter.php';
                        break;
                    case 'customform':
                        include 'partials/all/fill_custom_form.php';
                        break;
                    case 'viewform':
                        include 'partials/all/view_form_responses.php';
                        break;
                    case 'view_external-form':
                        include 'partials/all/view_external_form.php';
                        break;
                    default:
                        include 'partials/hr/dashboard_table.php';
                }
                ?>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/load_dropdowns.js"></script>
    <script src="../assets/js/load_checkbox.js"></script>
</body>

</html>