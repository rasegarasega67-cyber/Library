<?php
$title = 'Staff';
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';
require 'includes/actions.php';
include 'includes/validate.php';
include 'includes/staff-rules.php';

$data = ['name' => '', 'role' => '', 'email' => '', 'phone' => '', 'salary' => ''];
if ($posted) {
    $data = check_staff($fields, $roles);
    $ext = read_photo('photo', $errors);
    if (!$errors) {
        $photo = $ext ? save_cover($_FILES['photo'], $ext, 'staff') : '';
        try {
            run('INSERT INTO staff (name, role, email, phone, salary, photo) VALUES (?, ?, ?, ?, ?, ?)', 'ssssis', $data['name'], $data['role'], $data['email'], $data['phone'], (int) $data['salary'], $photo);
        } catch (mysqli_sql_exception $ex) {
            remove_photo($photo);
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
    <table class="table table-hover align-middle mb-0 stack js-table" data-server="staff">
      <thead><tr><th>ID</th><th>Name</th><th>Role</th><th>Email</th><th>Phone</th><th>Salary (Rs)</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr data-id="<?= (int) $row['id'] ?>"><?php foreach (['id', 'name', 'role', 'email', 'phone', 'salary'] as $col): ?><td><?php if ($col === 'name') photo_img($row['photo'] ?? ''); ?><?= e($row[$col]) ?></td><?php endforeach; ?><td><?php action_buttons('staff', $row['id'], $row['name']); ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div></div></div>
</main>
<script src="table-tools.js?v=5"></script>
<?php include 'includes/footer.php'; ?>
