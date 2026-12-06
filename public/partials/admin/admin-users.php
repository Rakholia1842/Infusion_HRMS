<?php

// Sanitize and validate limit and page from GET
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
$limit = in_array($limit, [5, 10, 25, 100]) ? $limit : 5;

$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total rows for pagination
$totalStmt = $pdo->query("SELECT COUNT(*) FROM users");
$totalRows = $totalStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

require_once "../includes/utils/dropdowns_desig_depart.php";
$departments = getDepartments($pdo);
$designations = getDesignations($pdo);

// Fetch users (simple version)
$stmt = $pdo->query("SELECT uid, name, email, role, department, status, created_at FROM users ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Users</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
        <i class="fas fa-user-plus me-1"></i> Add User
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
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $index => $user): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars(ucfirst((string) $user['role'])) ?></span></td>
                    <td><span class="badge bg-primary"><?= htmlspecialchars(ucfirst((string) $user['department'])) ?></span></td>
                    <td>
                        <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                            <?= htmlspecialchars(ucfirst((string) $user['status'])) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                    <td>

                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#userModal"
                            data-uid="<?= htmlspecialchars((string) $user['uid']) ?>" data-name="<?= htmlspecialchars($user['name']) ?>"
                            data-email="<?= htmlspecialchars($user['email']) ?>" data-role="<?= htmlspecialchars((string) $user['role']) ?>"
                            data-department="<?= htmlspecialchars((string) $user['department']) ?>" data-status="<?= htmlspecialchars((string) $user['status']) ?>">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-outline-danger delete-user-btn" data-uid="<?= htmlspecialchars((string) $user['uid']) ?>" onclick="return confirm('Are you sure?')">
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
                <a class="page-link" href="?tab=<?= urlencode($currentTab) ?>&limit=<?= $limit ?>&page=<?= $i ?>">
                    <?= $i ?>
                </a>
            </li>
        <?php endfor; ?>

    </ul>
    <p class="text-muted">
        Showing <?= count($users) ?> of <?= $totalRows ?> users.
    </p>
</nav>



</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" action="..\includes\user_save.php" class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title">Add New User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="uid" id="user_uid">
        <div class="row g-3">
          <div class="col-md-6">
            <label>Name</label>
            <input name="name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
          </div>
          <div class="col-md-3">
            <label>Designation</label>
            <select name="designation" class="form-select" required></select>
          </div>
          <div class="col-md-3">
            <label>Department</label>
            <select name="department" class="form-select" required></select>
          </div>
          <div class="col-md-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
              <option disabled selected>Select Options</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" name="save_user" type="submit">Save User</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Switch Logic -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const userModal = document.getElementById('userModal');
  userModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    const uid = button.getAttribute('data-uid');
    const name = button.getAttribute('data-name');
    const email = button.getAttribute('data-email');
    const role = button.getAttribute('data-role');
    const department = button.getAttribute('data-department');
    const status = button.getAttribute('data-status');

    userModal.querySelector('#user_uid').value = uid || '';
    userModal.querySelector('input[name="name"]').value = name || '';
    userModal.querySelector('input[name="email"]').value = email || '';
    userModal.querySelector('input[name="password"]').value = '';
    userModal.querySelector('select[name="designation"]').value = role || '';
    userModal.querySelector('select[name="department"]').value = department || '';
    userModal.querySelector('select[name="status"]').value = status || '';

    userModal.querySelector('.modal-title').innerText = uid ? 'Edit User' : 'Add New User';
    console.log(department);
    
  });
});
</script>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../assets/js/admin_deleteUser.js"></script>
<script src="../assets/js/load_dropdowns.js"></script>