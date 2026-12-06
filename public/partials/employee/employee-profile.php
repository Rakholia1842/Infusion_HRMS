<?php

$uid = $_SESSION['user_uid'] ?? null;

if (!$uid) {
    header("Location: login");
    exit;
}

require_once '../includes/employee_profile.php';
$profile = getEmployeeProfileData($uid, $pdo);

?>
<head>
    <style>


.bg-gradient-warning {
    background: linear-gradient(45deg, #fbd786, #f7797d);
}
.card {
    border-radius: 10px;
}
.card-header {
    font-weight: 600;
    font-size: 1rem;
}


p {
    margin-bottom: 1.5rem;
    font-size: 14px;
}




    </style>
</head>


<div class="container-fluid my-5">
    <div class="row justify-content-center mb-4">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-4 bg-light">
                <div class="card-body p-4">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-2 text-center">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($profile['name']) ?>&background=random&size=128" class="rounded-circle shadow" alt="Avatar">
                        </div>
                        <div class="col-md-10">
                            <h3 class="text-primary mb-1"><i class="fas fa-user-circle me-2"></i><?= ucwords(htmlspecialchars($profile['name'])) ?></h3>
                            <p class="text-muted mb-0">Welcome back to your employee dashboard!</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card bg-white shadow-sm border-0 rounded-3 h-100">
                                <div class="card-body">
                                    <h5 class="card-title text-secondary border-bottom pb-2 mb-3"><i class="fas fa-id-card me-2"></i>Personal Details</h5>
                                    <p><strong>Email:</strong> <?= htmlspecialchars($profile['email']) ?></p>
                                    <p><strong>Mobile:</strong> <?= !empty($profile['mobile']) ? htmlspecialchars($profile['mobile']) : 'Not Available' ?></p>
                                    <p><strong>Status:</strong> <?= htmlspecialchars(ucfirst((string) $profile['status'])) ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-white shadow-sm border-0 rounded-3 h-100">
                                <div class="card-body">
                                    <h5 class="card-title text-secondary border-bottom pb-2 mb-3"><i class="fas fa-building me-2"></i>Job Details</h5>
                                    <?php $h = fn($v) => htmlspecialchars((string) ($v ?? '')); ?>
                                    <p><strong>Department:</strong> <?= $h($profile['department']) ?></p>
                                    <p><strong>Designation:</strong> <?= $h($profile['designation']) ?></p>
                                    <p><strong>Joining Location:</strong> <?= $h($profile['joining_location']) ?: '-' ?></p>
                                    <p><strong>Joining Date:</strong> <?= !empty($profile['joining_date']) ? date('d-m-Y', strtotime($profile['joining_date'])) : '-' ?></p>
                                    <p><strong>Employment Type:</strong> <?= $h($profile['employment_type']) ?: '-' ?></p>
                                    <?php if (strtolower((string) $profile['employment_type']) === 'contractual') { ?>
                                        <p><strong>Contract Tenure:</strong> <?= $h($profile['contract_tenure']) ?: '-' ?></p>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <a href="../includes/download_offer.php?file=<?= urlencode(basename((string) $profile['offer_letter_path'])) ?>" class="btn btn-outline-primary shadow-sm" target="_blank">
                            <i class="fas fa-download me-2"></i>Download Offer Letter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Reset -->
    <div class="row justify-content-center">
        
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-gradient-warning text-dark rounded-top-4">
                    <i class="fas fa-key me-2"></i>Reset Your Password
                </div>
                <div class="card-body">
                    <form method="post" action="../includes/update_employee_password.php" class="row g-3">
                        <div class="col-md-6">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" name="new_password" id="newPassword" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="confirmPassword" class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" id="confirmPassword" class="form-control" required>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-sync-alt me-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>




