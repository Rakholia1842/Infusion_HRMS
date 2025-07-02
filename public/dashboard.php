<?php
require_once "../init.php";


if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login");
    exit;
}




$role = $_SESSION['user_role'] ?? '';

$allowedTabs = [
    'admin' => ['users', 'departments', 'designations', 'templates'],
    'hr' => ['all', 'approved', 'active', 'createform'],
    'sales' => ['profile', 'offerletter']
];

// Define default tab for each role
$defaultTabs = [
    'admin' => 'users',
    'hr' => 'all',
    'sales' => 'profile'
];

// Determine current tab from URL or set default based on role
$currentTab = $_GET['tab'] ?? ($defaultTabs[$role] ?? '');


if (!in_array($currentTab, $allowedTabs[$role] ?? [])) {
    header("Location: dashboard.php?tab=unauthorized");
    exit;
}

// Pagination & Data Fetching Logic (Same as you already have)
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
$offset = ($page - 1) * $limit;
$limit = in_array($limit, [5, 10, 25, 100]) ? $limit : 5;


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
} elseif ($currentTab === 'active') {
    $rowsToShow = $approvedRows;
} elseif ($currentTab === 'createform') {
    $rowsToShow = []; // <--- prevents the warning
} else {
    $rowsToShow = $allRows;
}

$totalPages = ceil($totalRows / $limit);
?>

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
            <a href="#" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-dark text-decoration-none">
                <span class="fs-5 fw-bold">Dashboard</span>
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

                <!-- Dynamic alerts -->
                <?php include 'partials/alerts.php'; ?>


                <?php
                switch ($currentTab) {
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
                    case 'profile':
                        include 'partials/employee/employee-profile.php';
                        break;
                    case 'offerletter':
                        include 'partials/employee/employee-offerletter.php';
                        break;
                    default:
                        include 'partials/hr/dashboard_table.php';
                }
                ?>




                

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>