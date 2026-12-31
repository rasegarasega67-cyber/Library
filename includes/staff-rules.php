<?php
// Staff fields and checks, shared by staff.php and edit-staff.php
$fields = ['name' => 'Full name', 'role' => 'Role', 'email' => 'Email', 'phone' => 'Phone', 'salary' => 'Salary (Rs)'];
$roles = ['Librarian', 'Assistant', 'Clerk'];

function check_staff($fields, $roles, $id = 0) {
    global $errors;
    $data = required($fields);
    if (!isset($errors['name']) && !preg_match('/^[\p{L}\p{M} .\'-]{2,100}$/u', $data['name'])) $errors['name'] = 'Name can contain only letters, spaces and dots.';
    if (!isset($errors['role']) && !in_array($data['role'], $roles, true)) $errors['role'] = 'Choose a role from the list.';
    if (!isset($errors['email']) && (strlen($data['email']) > 100 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL))) $errors['email'] = 'Enter a valid email address.';
    if (!isset($errors['phone']) && !preg_match('/^[6-9][0-9]{9}$/', $data['phone'])) $errors['phone'] = 'Enter a valid 10-digit mobile number.';
    if (!isset($errors['salary']) && filter_var($data['salary'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10000000]]) === false) $errors['salary'] = 'Salary must be a whole number above 0.';
    check_taken('staff', 'staff member', $data, $id);
    if (!token_ok()) $errors['token'] = 'Session expired. Please submit again.';
    return $data;
}
// The form used by both pages
function staff_form($action, $fields, $roles, $data, $button, $photo = '') { ?>
    <form data-photo="<?= e($photo) ?>" method="post" action="<?= e($action) ?>" class="row g-3" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
      <?php foreach ($fields as $key => $label): ?>
        <div class="col-md-3">
          <label class="form-label" for="<?= $key ?>"><?= $label ?> *</label>
          <?php if ($key === 'role'): ?>
            <select class="form-select" id="role" name="role">
              <option value="">Choose...</option>
              <?php foreach ($roles as $role): ?><option<?= $data['role'] === $role ? ' selected' : '' ?>><?= $role ?></option><?php endforeach; ?>
            </select>
          <?php else: ?>
            <input class="form-control" id="<?= $key ?>" name="<?= $key ?>" value="<?= e($data[$key]) ?>">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php photo_input('Staff photo'); ?>
      <div class="col-12"><button type="submit" class="btn btn-primary"><?= e($button) ?></button></div>
    </form>
<?php }
