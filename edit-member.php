<?php
$title = 'Edit Member';
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';
include 'includes/validate.php';

$id = (int) ($_GET['id'] ?? 0);
$row = run('SELECT * FROM members WHERE id = ?', 'i', $id)->get_result()->fetch_assoc();
if (!$row) { flash('danger', 'Member not found.'); header('Location: members.php'); exit; }

$fields = ['name' => 'Full name', 'email' => 'Email', 'phone' => 'Phone'];
$data = ['name' => $row['name'], 'email' => $row['email'], 'phone' => $row['phone']]; // old values

if ($posted) {
    $data = required($fields);
    $data['phone'] = str_replace(' ', '', $data['phone']);
    if (!isset($errors['name']) && !preg_match('/^[\p{L}\p{M} .\'-]{2,100}$/u', $data['name'])) $errors['name'] = 'Name can contain only letters, spaces and dots.';
    if (!isset($errors['email']) && (strlen($data['email']) > 100 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL))) $errors['email'] = 'Enter a valid email address.';
    if (!isset($errors['phone']) && !valid_phone($data['phone'])) $errors['phone'] = 'Enter a valid 10-digit mobile number.';
    check_taken('members', 'member', $data, $id);
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if ($password !== '' && (strlen($password) < 6 || strlen($password) > 72)) $errors['password'] = 'Password needs 6 to 72 characters.';
    if (!token_ok()) $errors['token'] = 'Session expired. Please submit again.';
    $ext = read_photo('photo', $errors);
    if (!$errors) {
        try {
            run('UPDATE members SET name = ?, email = ?, phone = ? WHERE id = ?', 'sssi', $data['name'], $data['email'], $data['phone'], $id);
            if ($password !== '') run('UPDATE members SET password_hash = ? WHERE id = ?', 'si', password_hash($password, PASSWORD_DEFAULT), $id);
            if ($ext && ($photo = save_cover($_FILES['photo'], $ext, 'members'))) {
                run('UPDATE members SET photo = ? WHERE id = ?', 'si', $photo, $id);
                remove_photo($row['photo'] ?? '');
            }
            flash('success', 'Member updated successfully.');
            header('Location: members.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $errors['db'] = $ex->getCode() === 1062 ? 'Another member already has this email.' : 'Could not update the member.';
        }
    }
}
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <h1 class="h3 mb-4">Edit Member</h1>
  <div class="card"><div class="card-body">
    <?php show_result($fields, $data); ?>
    <form data-photo="<?= e($row['photo'] ?? '') ?>" method="post" action="edit-member.php?id=<?= $id ?>" class="row g-3" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
      <?php foreach ($fields as $key => $label): ?>
        <div class="col-md-4">
          <label class="form-label" for="<?= $key ?>"><?= $label ?> *</label>
          <input class="form-control" id="<?= $key ?>" name="<?= $key ?>" value="<?= e($data[$key]) ?>">
        </div>
      <?php endforeach; ?>
      <div class="col-md-6">
        <label class="form-label" for="password">New login password (leave blank to keep the old one)</label>
        <input class="form-control" id="password" name="password" type="password" autocomplete="new-password">
      </div>
      <?php photo_input('Member photo'); ?>
      <div class="col-12">
        <button type="submit" class="btn btn-primary">Update member</button>
        <a class="btn btn-outline-secondary" href="members.php">Cancel</a>
      </div>
    </form>
  </div></div>
</main>
<?php include 'includes/footer.php'; ?>
<script src="eye.js?v=1"></script>
