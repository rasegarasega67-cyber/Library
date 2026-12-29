<?php
$title = 'View Staff';
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';
include 'includes/staff-rules.php';

$row = run('SELECT * FROM staff WHERE id = ?', 'i', (int) ($_GET['id'] ?? 0))->get_result()->fetch_assoc();
if (!$row) { flash('danger', 'Staff not found.'); header('Location: staff.php'); exit; }

include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <h1 class="h3 mb-4">Staff details</h1>
  <div class="card"><div class="card-body">
    <?php photo_img($row['photo'] ?? '', 120); ?>
    <table class="table">
      <?php foreach ($fields as $col => $label): ?>
        <tr><th><?= $label ?></th><td class="text-break"><?= htmlspecialchars($row[$col]) ?></td></tr>
      <?php endforeach; ?>
    </table>
    <a class="btn btn-primary" href="edit-staff.php?id=<?= (int) $row['id'] ?>">Edit</a>
    <a class="btn btn-outline-secondary" href="staff.php">Back</a>
  </div></div>
</main>
<?php include 'includes/footer.php'; ?>
