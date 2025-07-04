<?php

// Ensure only Admin can access
if (!isset($_SESSION['user_logged_in']) || $_SESSION['department'] !== 'Admin') {
  header("Location: login");
  exit;
}

// Fetch all templates
$stmt = $pdo->query("SELECT * FROM offer_templates ORDER BY created_at DESC");
$templates = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-5">
  <h2 class="mb-4">📄 Manage Offer Letter Templates</h2>

  <div class="mb-3">
    <a href="partials/admin/edit_offer_template" class="btn btn-success">➕ Create New Template</a>
  </div>

  <?php if (count($templates) === 0): ?>
    <div class="alert alert-info">No offer templates found.</div>
  <?php else: ?>
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Version</th>
          <th>Status</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($templates as $i => $template): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($template['name']) ?></td>
            <td><?= htmlspecialchars($template['version']) ?></td>
            <td>
              <?php if ($template['is_active']): ?>
                <span class="badge bg-success">Active</span>
              <?php else: ?>
                <span class="badge bg-secondary">Inactive</span>
              <?php endif; ?>
            </td>
            <td><?= date('d M Y, h:i A', strtotime($template['created_at'])) ?></td>
            <td>
              <a href="partials/admin/edit_offer_template?id=<?= $template['id'] ?>" class="btn btn-primary btn-sm">✏️ Edit</a>
              <a href="partials/admin/preview_offer_template?id=<?= $template['id'] ?>" class="btn btn-info btn-sm" target="_blank">🔍 Preview</a>
              <?php if (!$template['is_active']): ?>
                <form method="POST" action="../includes/set_active_template.php" style="display:inline;">
                  <input type="hidden" name="template_id" value="<?= $template['id'] ?>">
                  <button type="submit" class="btn btn-outline-success btn-sm">✅ Activate</button>
                </form>
                <form method="POST" action="../includes/set_active_template.php" style="display:inline;">
                  <input type="hidden" name="template_id" value="<?= $template['id'] ?>">
                  <input type="hidden" name="delete" value="delete">
                  <button type="submit" class="btn btn-outline-danger btn-sm"> 🗑️ Delete</button>
                </form>
              <?php endif; ?>
              
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
