<?php
$uid = $_SESSION['user_uid'];
$designation = $_SESSION['designation'];
$department = $_SESSION['department'];

$limitParam = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;


// ✅ Step 1: Get list of form_ids user has already submitted
$submittedStmt = $pdo->prepare("
    SELECT DISTINCT form_id 
    FROM custom_form_responses 
    WHERE uid = :uid
");
$submittedStmt->execute(['uid' => $uid]);
$submittedFormIds = $submittedStmt->fetchAll(PDO::FETCH_COLUMN);

// ✅ Step 2: Get forms user is allowed to respond to
$responderStmt = $pdo->prepare("
    SELECT id, form_name, can_submit_multiple
    FROM custom_forms
    WHERE is_active = 1
      AND (
          JSON_CONTAINS(response_designations, JSON_QUOTE(?))
          OR JSON_CONTAINS(response_departments, JSON_QUOTE(?))
      )
");
// Bound values, not pasted into the SQL (a designation name with a quote broke or altered the query).
$responderStmt->execute([(string) $designation, (string) $department]);
$allResponderForms = $responderStmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ Step 3: Filter based on can_submit_multiple and previous submission
$responderForms = [];
foreach ($allResponderForms as $form) {
    $alreadySubmitted = in_array($form['id'], $submittedFormIds);
    if ($form['can_submit_multiple'] == 1 || !$alreadySubmitted) {
        $responderForms[] = $form;
    }
}

// ✅ Step 4: Get forms user is allowed to view (viewers)
$viewerStmt = $pdo->prepare("
    SELECT id, form_name
    FROM custom_forms
    WHERE is_active = 1
      AND (
          JSON_CONTAINS(view_designations, JSON_QUOTE(?))
          OR JSON_CONTAINS(view_departments, JSON_QUOTE(?))
      )
");
$viewerStmt->execute([(string) $designation, (string) $department]);
$viewerForms = $viewerStmt->fetchAll(PDO::FETCH_ASSOC);

// 🔍 OPTIONAL DEBUG (Remove in prod)
// die(json_encode(['responder' => $responderForms, 'viewer' => $viewerForms]));



// getting external Forms

// Fetch the form
$formStmt = $pdo->prepare("SELECT ef.id, ef.title FROM external_forms as ef
JOIN external_form_targets as eft
ON ef.id = eft.form_id
WHERE 
JSON_CONTAINS(eft.user_id, JSON_QUOTE(?)) OR
JSON_CONTAINS(eft.designation_id, JSON_QUOTE(?)) OR
JSON_CONTAINS(eft.department_id, JSON_QUOTE(?))
");
$formStmt->execute([$uid, $designation, $department]);
$externalform = $formStmt->fetchAll(PDO::FETCH_ASSOC);


?>


<ul class="nav nav-pills flex-column mb-auto">

    <?php if ($role === 'HR'): ?>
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
                <a href="?tab=createform&limit=<?= $limitParam ?>" class="nav-link <?= $currentTab === 'createform' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-link me-2"></i> Create Form Link
                </a>
            </li>
        </ul>

        <!-- Form Responders -->
        <?php if (!empty($responderForms)): ?>
            <li class="nav-item fw-bold mt-3">Fill Forms</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($responderForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=customform&id=<?= $form['id'] ?>"
                            class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'customform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>


        <!-- form Viewers -->
        <?php if (!empty($viewerForms)): ?>
            <li class="nav-item fw-bold mt-3">View Forms</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($viewerForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=viewform&id=<?= $form['id'] ?>"
                            class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'viewform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-eye me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
                 <!-- External Embed form view -->
        <?php if (!empty($externalform)): ?>
            <li class="nav-item  mt-3"><b>Embed Builder</b>
                <ul class="nav nav-pills flex-column mb-auto ps-3">
                    <?php foreach ($externalform as $form): ?>
                        <li class="nav-item">
                            <a href="?tab=view_external-form&id=<?= $form['id'] ?>"
                                class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'view_external-form' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                                <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['title']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endif; ?>



    <?php endif; ?>


    <?php if ($role === 'Admin'): ?>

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
                    <a href="?tab=external-form"
                        class="nav-link <?= $currentTab === 'external-form' ? 'active' : 'link-dark' ?>">
                        <i class="fas fa-file-alt me-2"></i> Embed Form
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

       
        <!-- Form Responders -->
        <?php if (!empty($responderForms)): ?>
            <li class="nav-item fw-bold mt-3">Fill Forms</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($responderForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=customform&id=<?= $form['id'] ?>"
                            class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'customform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- form Viewers -->
        <?php if (!empty($viewerForms)): ?>
            <li class="nav-item fw-bold mt-3">View Forms</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($viewerForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=viewform&id=<?= $form['id'] ?>"
                            class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'viewform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-eye me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
                 <!-- External Embed form view -->
        <?php if (!empty($externalform)): ?>
            <li class="nav-item  mt-3"><b>Embed Builder</b>
                <ul class="nav nav-pills flex-column mb-auto ps-3">
                    <?php foreach ($externalform as $form): ?>
                        <li class="nav-item">
                            <a href="?tab=view_external-form&id=<?= $form['id'] ?>"
                                class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'view_external-form' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                                <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['title']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endif; ?>

    <?php endif; ?>

    
    <?php if ($role === 'Sales'): ?>
        
        <!-- External Embed form view -->
        <?php if (!empty($externalform)): ?>
            <li class="nav-item  mt-3"><b>Embed Builder</b>
                <ul class="nav nav-pills flex-column mb-auto ps-3">
                    <?php foreach ($externalform as $form): ?>
                        <li class="nav-item">
                            <a href="?tab=view_external-form&id=<?= $form['id'] ?>"
                                class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'view_external-form' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                                <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['title']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endif; ?>

        <!-- Form Responders -->
        <?php if (!empty($responderForms)): ?>
            <li class="nav-item fw-bold mt-3">Fill Forms</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($responderForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=customform&id=<?= $form['id'] ?>"
                            class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'customform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-pencil-alt me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- form Viewers -->
        <?php if (!empty($viewerForms)): ?>
            <li class="nav-item fw-bold mt-3">View Forms</li>
            <ul class="nav nav-pills flex-column mb-auto ps-3">
                <?php foreach ($viewerForms as $form): ?>
                    <li class="nav-item">
                        <a href="?tab=viewform&id=<?= $form['id'] ?>"
                            class="nav-link <?= (isset($_GET['tab'], $_GET['id']) && $_GET['tab'] === 'viewform' && $_GET['id'] == $form['id']) ? 'active' : 'link-dark' ?>">
                            <i class="fas fa-eye me-2"></i> <?= htmlspecialchars($form['form_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

    <?php endif; ?>

</ul>