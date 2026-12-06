<?php

// Sanitize and validate limit and page from GET
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
$limit = in_array($limit, [5, 10, 25, 100]) ? $limit : 5;

$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total rows for pagination
$totalStmt = $pdo->query("SELECT COUNT(*) FROM designations");
$totalRows = $totalStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);


// Fetch users (simple version)
$stmt = $pdo->query("SELECT id, title, created_at FROM designations ORDER BY created_at DESC");
$designation = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>



<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Designations</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
        <i class="fas fa-solid fa-plus me-1"></i> Add More
    </button>
</div>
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

<!-- Users Table -->
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle" id="userTable">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Designation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($designation as $index => $user): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($user['title']) ?></td>
                    <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                    <td>

                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#userModal"
                            data-uid="<?= htmlspecialchars((string) $user['id']) ?>" data-role="<?= htmlspecialchars((string) $user['title']) ?>">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-outline-danger delete-user-btn" data-id="<?= htmlspecialchars((string) $user['id']) ?>">
                            Delete
                        </button>


                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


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
    Showing <?= count($designation) ?> of <?= $totalRows ?> users.
</p>
</nav>

</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="../includes/designation_save.php" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Designation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="uid" id="user_uid">
                <div class="row g-3">
                    
                    <div class="col-md-3">
                        <label>Designation</label>
                        <input name="role" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary" name="save_user" type="submit">Save</button>
                <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const userModal = document.getElementById('userModal');
            userModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                const uid = button.getAttribute('data-uid');
                const role = button.getAttribute('data-role');
                

                userModal.querySelector('#user_uid').value = uid || '';
                userModal.querySelector('input[name="role"]').value = role || '';

                userModal.querySelector('.modal-title').innerText = uid ? 'Edit Designation' : 'Add New Designation';
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/admin_deletedesignation.js"></script>