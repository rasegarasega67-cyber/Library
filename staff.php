<?php
$title = 'Staff';
require 'includes/auth.php';
require 'db.php';
require 'includes/actions.php';
include 'includes/validate.php';
include 'includes/staff-rules.php';

$data = ['name' => '', 'role' => '', 'email' => '', 'phone' => '', 'salary' => ''];
if ($posted) {
    $data = check_staff($fields, $roles);
    if (!$errors) {
        try {
            run('INSERT INTO staff (name, role, email, phone, salary) VALUES (?, ?, ?, ?, ?)', 'ssssi', $data['name'], $data['role'], $data['email'], $data['phone'], (int) $data['salary']);
        } catch (mysqli_sql_exception $ex) {
            $errors['db'] = $ex->getCode() === 1062 ? 'A staff member with this email is already saved.' : 'Could not save. Check that the staff table is created.';
        }
    }
}
$rows = [];
try {
    $rows = db()->query('SELECT * FROM staff ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $ex) {
    $errors['db'] = 'Could not read the staff table. Run staff.sql in phpMyAdmin.';
}
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <h1 class="h3 mb-4">Staff</h1>
  <?php show_flash(); ?>
  <div class="card shadow-sm mb-3"><div class="card-header fw-semibold">New staff</div><div class="card-body">
    <?php show_result($fields, $data); if (!$posted && $errors) echo '<div class="alert alert-danger">' . e($errors['db']) . '</div>'; ?>
    <?php staff_form('staff.php', $fields, $roles, $data, 'Add staff'); ?>
  </div></div>
  <div class="card shadow-sm"><div class="card-header fw-semibold">Staff saved in database (<?= count($rows) ?>)</div><div class="card-body"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0 js-table">
      <thead><tr><th>ID</th><th>Name</th><th>Role</th><th>Email</th><th>Phone</th><th>Salary (Rs)</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr><?php foreach (['id', 'name', 'role', 'email', 'phone', 'salary'] as $col): ?><td><?= e($row[$col]) ?></td><?php endforeach; ?><td><?php action_buttons('staff', $row['id'], $row['name']); ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div></div></div>
</main>
<script src="table-tools.js"></script>
<?php include 'includes/footer.php'; ?>
