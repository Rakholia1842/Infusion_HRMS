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

$stmt = $pdo->query("SELECT * FROM onboarding_tokens ORDER BY issued_at DESC");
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
                    $status = (strtotime($row['expires_at']) < time() ? 'Expired' : 'Active');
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