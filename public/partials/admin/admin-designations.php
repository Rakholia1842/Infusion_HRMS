<?php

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
                            data-uid="<?= $user['id'] ?>" data-role="<?= $user['title'] ?>">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-outline-danger delete-user-btn" data-id="<?= $user['id'] ?>">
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