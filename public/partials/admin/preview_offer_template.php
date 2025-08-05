<?php
require_once "../../../init.php";

if (!isset($_SESSION['user_logged_in']) || $_SESSION['department'] !== 'Admin') {
  header("Location: ../../login");
  exit;
}

$templateId = $_GET['id'] ?? null;

if (!$templateId || !is_numeric($templateId)) {
  die("Invalid template ID.");
}

// Fetch the template
$stmt = $pdo->prepare("SELECT * FROM offer_templates WHERE id = ?");
$stmt->execute([$templateId]);
$template = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$template) {
  die("Template not found.");
}

?>
<!DOCTYPE html>
<html>
<head>
  <title>Preview Offer Template</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-4"  style="margin-bottom: 20px; ">
    <h2 class="mb-4">👁️ Preview: <?= htmlspecialchars($template['name']) ?> (v<?= htmlspecialchars($template['version']) ?>)</h2>
    <div class="border p-4 bg-white shadow">
      <?= $template['html'] ?>
    </div>
    <div class="mt-3">
      <a href="../../dashboard?tab=manage_offer" class="btn btn-secondary">⬅️ Back to Templates</a>
    </div>
  </div>
</body>
</html>
