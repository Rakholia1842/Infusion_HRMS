    <?php

    if (!isset($_SESSION['user_logged_in'])) {
        header("Location: ../public/dashboard");
        exit;
    }

    $uid = $_SESSION['user_uid'];
    $designation_id = $_SESSION['designation_id'];
    $department_id = $_SESSION['department_id'];

    $formId = $_GET['id'] ?? null;

    if (!$formId) {
        echo "Invalid form ID.";
        exit;
    }

    // Fetch the form
    $formStmt = $pdo->prepare("SELECT * FROM external_forms Where id = ?");
    $formStmt->execute([$formId]);
    $form = $formStmt->fetch(PDO::FETCH_ASSOC);




    if (!$form) {
        echo "Form not found or inactive.";
        exit;
    }




    ?>

    <div class="container mt-4">
        <h4 class="mb-4"><i class="fas fa-external-link-alt me-2"></i>External Forms</h4>

        <?php if (count($form) === 0): ?>
            <div class="alert alert-info">
                No external forms assigned to you yet.
            </div>
        <?php else: ?>
            
                <div class="card mb-4 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><?= htmlspecialchars($form['title']) ?></h5>
                        <small class="text-muted"><?= date('d M Y', strtotime($form['created_at'])) ?></small>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($form['description'])): ?>
                            <p class="text-muted"><?= nl2br(htmlspecialchars($form['description'])) ?></p>
                        <?php endif; ?>
                        <div class="ratio ratio-16x9 mb-3">
                            <?php $iframe = hrms_embed_iframe((string) $form['embed_url']); ?>
                            <?= $iframe !== '' ? $iframe : '<p class="text-danger">This form link is not a valid https:// address.</p>' ?>
                        </div>
                    </div>
                </div>
            
        <?php endif; ?>
    </div>
