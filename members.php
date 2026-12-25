<?php
$title = 'Members';
require 'includes/auth.php';
require 'db.php';
require 'includes/actions.php';
include 'includes/validate.php';
$fields = ['name' => 'Full name', 'email' => 'Email', 'phone' => 'Phone'];
$data = ['name' => '', 'email' => '', 'phone' => ''];
if ($posted) {
    $data = required($fields);
    if (!isset($errors['name']) && !preg_match('/^[\p{L}\p{M} .\'-]{2,100}$/u', $data['name'])) $errors['name'] = 'Name can contain only letters, spaces and dots.';
    if (!isset($errors['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
    if (!isset($errors['phone']) && !valid_phone($data['phone'])) $errors['phone'] = 'Enter a valid 10-digit mobile number.';
    if (!$errors) {
        try {
            run('INSERT INTO members (name, email, phone, joined) VALUES (?, ?, ?, ?)', 'ssss', $data['name'], $data['email'], $data['phone'], date('Y-m-d'));
        } catch (mysqli_sql_exception $ex) {
            $errors['db'] = $ex->getCode() === 1062 ? 'A member with this email is already saved.' : 'Could not save the member. Check that MySQL is running.';
        }
    }
}
$rows = db()->query('SELECT * FROM members ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Members</h1>
  </div>
<div class="mb-3"><div class="card shadow-sm"><div class="card-header fw-semibold">New member</div><div class="card-body"><?php show_result($fields, $data); ?><form id="memberForm" method="post" action="members.php" novalidate class="row g-3"><div class="col-md-4"><label class="form-label" for="name">Full name *</label><input class="form-control" id="name" name="name" value="<?= e($data['name']) ?>" type="text" required></div><div class="col-md-4"><label class="form-label" for="email">Email *</label><input class="form-control" id="email" name="email" value="<?= e($data['email']) ?>" type="email" required></div><div class="col-md-4"><label class="form-label" for="phone">Phone *</label><input class="form-control" id="phone" name="phone" value="<?= e($data['phone']) ?>" type="tel" pattern="[0-9 ]{10,11}" maxlength="11" required></div><div class="col-12"><button type="submit" class="btn btn-primary">Add member</button></div></form></div></div></div><?php show_flash(); ?>
<div class="card shadow-sm mb-3"><div class="card-header fw-semibold">Members saved in database (<?= count($rows) ?>)</div><div class="card-body"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0 js-table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr><?php foreach (['id', 'name', 'email', 'phone', 'joined'] as $col): ?><td><?= htmlspecialchars($row[$col]) ?></td><?php endforeach; ?><td><?php action_buttons('member', $row['id'], $row['name']); ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div></div></div>

</main>
<script src="table-tools.js"></script>
<?php include 'includes/footer.php'; ?>
