<?php
$role = $_SESSION['department'] ?? '';
$limitParam = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
?>

<ul class="nav nav-pills flex-column mb-auto">

    <?php if ($role === 'HR'): ?>
        <li class="nav-item fw-bold">Employee Onboarding</li>
        <ul class="nav nav-pills flex-column mb-auto ps-3">
            <li class="nav-item">
                <a href="?tab=all&limit=<?= $limitParam ?>" class="nav-link <?= $currentTab === 'all' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-users me-2"></i> All Applications
                </a>
            </li>
            <li>
                <a href="?tab=approved&limit=<?= $limitParam ?>" class="nav-link <?= $currentTab === 'approved' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-user-check me-2"></i> Offer Letter Status
                </a>
            </li>
            <li>
                <a href="?tab=active&limit=<?= $limitParam ?>" class="nav-link <?= $currentTab === 'active' ? 'active' : 'link-dark' ?>">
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
        <li class="nav-item fw-bold mt-3">User Management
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
        </li>
        <li class="nav-item fw-bold mt-3">Offer Letter Panel
        <ul class="nav nav-pills flex-column mb-auto ps-3">
            <li class="nav-item">
                <a href="?tab=templates" class="nav-link <?= $currentTab === 'templates' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-file-alt me-2"></i> Manage Offer Fields
                </a>
            </li>
            <li class="nav-item">
                <a href="?tab=manage_offer" class="nav-link <?= $currentTab === 'manage_offer' ? 'active' : 'link-dark' ?>">
                    <i class="fas fa-file-alt me-2"></i> Manage Offer Templates
                </a>
            </li>
        </ul>
        </li>
    <?php endif; ?>


    <?php if ($role === 'Sales'): ?>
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
