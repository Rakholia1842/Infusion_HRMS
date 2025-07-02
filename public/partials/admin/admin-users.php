<?php

// Fetch users (simple version)
$stmt = $pdo->query("SELECT uid, name, email, role, department, status, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Users</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
        <i class="fas fa-user-plus me-1"></i> Add User
    </button>
</div>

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
                    <td><span class="badge bg-secondary"><?= ucfirst($user['role']) ?></span></td>
                    <td><span class="badge bg-primary"><?= ucfirst($user['department']) ?></span></td>
                    <td>
                        <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                            <?= ucfirst($user['status']) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                    <td>

                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#userModal"
                            data-uid="<?= $user['uid'] ?>" data-name="<?= htmlspecialchars($user['name']) ?>"
                            data-email="<?= htmlspecialchars($user['email']) ?>" data-role="<?= $user['role'] ?>"
                            data-department="<?= $user['department'] ?>" data-status="<?= $user['status'] ?>">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-outline-danger delete-user-btn" data-uid="<?= $user['uid'] ?>">
                            Delete
                        </button>


                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="../includes/user_save.php" class="modal-content">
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
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Designation</label>
                        <input name="role" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Department</label>
                        <select name="department" class="form-select" required>
                            <option disabled selected>Select Options</option>
                            <option value="hr">HR</option>
                            <option value="admin">Admin</option>
                            <option value="sales">Sales</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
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
                userModal.querySelector('input[name="role"]').value = role || '';
                userModal.querySelector('select[name="department"]').value = department || '';
                userModal.querySelector('select[name="status"]').value = status || '';

                userModal.querySelector('.modal-title').innerText = uid ? 'Edit User' : 'Add New User';
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/admin_deleteUser.js"></script>