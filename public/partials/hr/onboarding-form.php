<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_token'])) {
    $form_name = $_POST['form_name'];
    $email = $_POST['candidate_email'];
    $token = bin2hex(random_bytes(16));
    $issued_at = date('Y-m-d H:i:s');
    $expires_at = date('Y-m-d H:i:s', strtotime('+24 hours'));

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

// Sanitize and validate limit and page from GET
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
$limit = in_array($limit, [5, 10, 25, 100]) ? $limit : 5;

$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total rows for pagination
$totalStmt = $pdo->query("SELECT COUNT(*) FROM onboarding_tokens");
$totalRows = $totalStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);



$stmt = $pdo->query("SELECT * FROM onboarding_tokens ORDER BY issued_at DESC LIMIT $limit OFFSET $offset");
$tokens = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php if ($currentTab === 'createform'): ?>
    <div class="container mt-5">
        <h2 class="mb-4">Create Onboarding Form Link</h2>

        <form method="POST" class="row g-3">
            <div class="col-md-5">
                <label for="form_name" class="form-label">Select Form</label>
                <select name="form_name" id="form_name" class="form-select" required>
                    <option value="Employee Onboarding Form">Employee Onboarding Form</option>
                </select>
            </div>
            <!-- <div class="col-md-5">
                <label for="candidate_email" class="form-label">Candidate Email(s)</label>
                <input type="text" class="form-control" name="candidate_email" id="candidate_email"
                    placeholder="Enter multiple emails separated by commas">
            </div> -->
            <div class="col-md-2 align-self-end">
                <button type="submit" name="generate_token" class="btn btn-primary w-100">Publish</button>
            </div>
        </form>



        <hr class="my-4">

        <h4>Generated Links</h4>


     <!-- Limit Filter -->
        <form method="get" class="mb-3 d-flex align-items-center gap-2">
    <input type="hidden" name="tab" value="<?= htmlspecialchars($currentTab) ?>">
    <label class="me-2 mb-0">Show</label>
    <select name="limit" class="form-select w-auto" onchange="this.form.submit()">
        <?php foreach ([5, 10, 25, 100] as $opt): ?>
            <option value="<?= $opt ?>" <?= $limit == $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
    </select>
    <span class="ms-2">entries</span>
</form>


        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Form Name</th>
                    <!-- <th>Issued To</th> -->
                    <th>Link</th>
                    <th>Issued At</th>
                    <th>Expires At</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                foreach ($tokens as $row):
                    $link = "onboarding?token=" . urlencode($row['token']);
                    // $status = $row['is_used'] ? 'Used' : (strtotime($row['expires_at']) < time() ? 'Expired' : 'Active');
                    date_default_timezone_set('Asia/Kolkata'); // or your preferred timezone
                    if (!empty($row['expires_at']) && strtotime($row['expires_at']) !== false) {
                        $status = (strtotime($row['expires_at']) < time()) ? 'Expired' : 'Active';
                    } else {
                        $status = 'Active'; // Or set a default like 'Unknown'
                    }


                    ?>

                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['form_name']) ?></td>
                        <!-- <td><?= htmlspecialchars($row['issued_to_email']) ?></td> -->
                        <td><a href="<?= $link ?>" target="_blank">Open Link</a></td>
                        <td><?= date('d M Y, h:i A', strtotime($row['issued_at'])) ?></td>
                        <td><?= date('d M Y, h:i A', strtotime($row['expires_at'])) ?></td>
                        <td>

                            <span
                                class="badge bg-<?= $status === 'Active' ? 'success' : ($status === 'Used' ? 'secondary' : 'danger') ?>">
                                <?= $status ?>
                            </span>

                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

 <!-- Pagination -->
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                <a class="page-link"
                   href="?tab=<?= urlencode($currentTab) ?>&limit=<?= $limit ?>&page=<?= $i ?>">
                   <?= $i ?>
                </a>
            </li>
        <?php endfor; ?>
            
    </ul>
    <p class="text-muted">
    Showing <?= count($tokens) ?> of <?= $totalRows ?> Onboarding Links.
</p>
</nav>