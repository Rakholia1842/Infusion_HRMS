<?php
$role = $_SESSION['department'] ?? '';

$limitParam = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;


$uid = $_SESSION['user_uid'];

$responderForms = [];
$viewerForms = [];

$responderStmt = $pdo->prepare("
    SELECT f.id, f.form_name 
    FROM custom_forms f
    JOIN custom_form_target_audience ta ON f.id = ta.form_id
    WHERE f.is_active = 1
      AND (ta.user_id = :uid OR ta.designation_id = :designation OR ta.department_id = :department)
      AND ta.role_type = 'responder'
");
$responderStmt->execute([
    'uid' => $uid,
    'designation' => $_SESSION['designation'],
    'department' => $_SESSION['department'],
]);
$responderForms = $responderStmt->fetchAll(PDO::FETCH_ASSOC);


$viewerStmt = $pdo->prepare("
    SELECT f.id, f.form_name 
    FROM custom_forms f
    JOIN custom_form_target_audience ta ON f.id = ta.form_id
    WHERE f.is_active = 1
      AND (ta.user_id = :uid OR ta.designation_id = :designation OR ta.department_id = :department)
      AND ta.role_type = 'viewer'
");
$viewerStmt->execute([
    'uid' => $uid,
    'designation' => $_SESSION['designation'],
    'department' => $_SESSION['department'],
]);
$viewerForms = $viewerStmt->fetchAll(PDO::FETCH_ASSOC);
?>


<ul class="nav nav-pills flex-column mb-auto">

    <?php if ($role === 'HR'): ?>
        <!-- Form Responders -->
        <?php if (!empty($responderForms)): ?>
            <li class="nav-item fw-bold mt-3">📝 Forms to Fill</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($responderForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=customform&id=<?= $form['id'] ?>"
                            class="nav-link <?= ($_GET['tab'] === 'customform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>


        <!-- form Viewers -->
        <?php if (!empty($viewerForms)): ?>
            <li class="nav-item fw-bold mt-3">👁️ View Responses</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($viewerForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=viewform&id=<?= $form['id'] ?>"
                            class="nav-link <?= ($_GET['tab'] === 'viewform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-eye me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>


        <li class="nav-item fw-bold">Employee Onboarding</li>
        <ul class="nav nav-pills flex-column mb-auto ps-3">
            <li class="list-group-item">
                <a href="?tab=all&limit=<?= $limitParam ?>"
                    class="nav-link <?= $currentTab === 'all' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-users me-2"></i> Onboarding Submittion
                </a>
            </li>
            <li class="list-group-item">
                <a href="?tab=approved&limit=<?= $limitParam ?>"
                    class="nav-link <?= $currentTab === 'approved' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-user-check me-2"></i> Offer Letter Status
                </a>
            </li>
            <li>
                <a href="?tab=active&limit=<?= $limitParam ?>"
                    class="nav-link <?= $currentTab === 'active' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-user-tie me-2"></i> Employees Status
                </a>
            </li>
            <li>
                <a href="?tab=createform" class="nav-link <?= $currentTab === 'createform' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-link me-2"></i> Create Form Link
                </a>
            </li>
        </ul>

    <?php endif; ?>


    <?php if ($role === 'Admin'): ?>
        <!-- Form Responders -->
        <?php if (!empty($responderForms)): ?>
            <li class="nav-item fw-bold mt-3">📝 Forms to Fill</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($responderForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=customform&id=<?= $form['id'] ?>"
                            class="nav-link <?= ($_GET['tab'] === 'customform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- form Viewers -->
        <?php if (!empty($viewerForms)): ?>
            <li class="nav-item fw-bold mt-3">👁️ View Responses</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($viewerForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=viewform&id=<?= $form['id'] ?>"
                            class="nav-link <?= ($_GET['tab'] === 'viewform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-eye me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- <li class="nav-item  mt-3"><b>User Management</b> -->
        <li class="nav-item fw-bold">Employee Onboarding</li>
        <ul class="nav nav-pills flex-column mb-auto ps-3">
            <li class="nav-item">
                <a href="?tab=users" class="nav-link <?= $currentTab === 'users' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-user-cog me-2"></i> Manage Users
                </a>
            </li>
            <li class="nav-item">
                <a href="?tab=departments" class="nav-link <?= $currentTab === 'departments' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-building me-2"></i> Manage Departments
                </a>
            </li>
            <li class="nav-item">
                <a href="?tab=designations" class="nav-link <?= $currentTab === 'designations' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-briefcase me-2"></i> Manage Designations
                </a>
            </li>

        </ul>
        <!-- </li> -->
        <li class="nav-item  mt-3"><b>Offer Letter Panel</b>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <li class="nav-item">
                    <a href="?tab=templates" class="nav-link <?= $currentTab === 'templates' ? 'active' : 'link-dark' ?>">
                        <i class="fas fa-file-alt me-2"></i> Manage Offer Fields
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?tab=manage_offer"
                        class="nav-link <?= $currentTab === 'manage_offer' ? 'active' : 'link-dark' ?>">
                        <i class="fas fa-file-alt me-2"></i> Manage Offer Templates
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item  mt-3"><b>Form Builder</b>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <li class="nav-item">
                    <a href="?tab=create-form"
                        class="nav-link <?= $currentTab === 'create-form' ? 'active' : 'link-dark' ?>">
                        <i class="fas fa-file-alt me-2"></i> Create Form
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?tab=manage-form"
                        class="nav-link <?= $currentTab === 'manage-form' ? 'active' : 'link-dark' ?>">
                        <i class="fas fa-file-alt me-2"></i> Manage Form
                    </a>
                </li>
            </ul>
        </li>
    <?php endif; ?>


    <?php if ($role === 'Sales'): ?>
        <!-- Form Responders -->
        <?php if (!empty($responderForms)): ?>
            <li class="nav-item fw-bold mt-3">📝 Forms to Fill</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($responderForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=customform&id=<?= $form['id'] ?>"
                            class="nav-link <?= ($_GET['tab'] === 'customform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- form Viewers -->
        <?php if (!empty($viewerForms)): ?>
            <li class="nav-item fw-bold mt-3">👁️ View Responses</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($viewerForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=viewform&id=<?= $form['id'] ?>"
                            class="nav-link <?= ($_GET['tab'] === 'viewform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-eye me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <li class="nav-item fw-bold">Employee Panel</li>
        <ul class="nav nav-pills flex-column mb-auto ps-3">
            <li class="nav-item">
                <a href="?tab=profile" class="nav-link <?= $currentTab === 'profile' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-id-card me-2"></i> My Profile
                </a>
            </li>
            <li class="nav-item">
                <a href="?tab=offerletter" class="nav-link <?= $currentTab === 'offerletter' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-envelope-open-text me-2"></i> Offer Letter
                </a>
            </li>
        </ul>
    <?php endif; ?>

</ul>