<?php
$title = 'Edit Staff';
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';
include 'includes/validate.php';
include 'includes/staff-rules.php';

$id = (int) ($_GET['id'] ?? 0);
$row = run('SELECT * FROM staff WHERE id = ?', 'i', $id)->get_result()->fetch_assoc();
if (!$row) { flash('danger', 'Staff not found.'); header('Location: staff.php'); exit; }

$data = $row; // old values
if ($posted) {
    $data = check_staff($fields, $roles, $id);
    $ext = read_photo('photo', $errors);
    if (!$errors) {
        try {
            run('UPDATE staff SET name = ?, role = ?, email = ?, phone = ?, salary = ? WHERE id = ?', 'ssssii', $data['name'], $data['role'], $data['email'], $data['phone'], (int) $data['salary'], $id);
            if ($ext && ($photo = save_cover($_FILES['photo'], $ext, 'staff'))) {
                run('UPDATE staff SET photo = ? WHERE id = ?', 'si', $photo, $id);
                remove_photo($row['photo'] ?? '');
            }
            flash('success', 'Staff updated successfully.');
            header('Location: staff.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $errors['db'] = $ex->getCode() === 1062 ? 'Another staff member already has this email.' : 'Could not update.';
        }
    }
}
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <h1 class="h3 mb-4">Edit Staff</h1>
  <div class="card"><div class="card-body">
    <?php show_result($fields, $data); ?>
    <?php staff_form("edit-staff.php?id=$id", $fields, $roles, $data, 'Update staff', $row['photo'] ?? ''); ?>
    <a class="btn btn-outline-secondary mt-2" href="staff.php">Cancel</a>
  </div></div>
</main>
<?php include 'includes/footer.php'; ?>
