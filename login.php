<?php
$title = 'Admin Login';
$bodyClass = 'login-bg';
include 'includes/validate.php';
$fields = ['username' => 'Username'];
$data = ['username' => ''];
if ($posted) {
    $data = required($fields);
    if (!isset($errors['username']) && !preg_match('/^[A-Za-z0-9_.]{3,50}$/', $data['username'])) $errors['username'] = 'Username needs 3 or more letters or numbers.';
    $password = post('password');
    if ($password === '') $errors['password'] = 'Password is required.';
    elseif (strlen($password) < 6) $errors['password'] = 'Password needs at least 6 characters.';
}
include 'includes/header.php';
?>
<main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
  <div class="card shadow-sm w-100 login-card"><div class="card-body p-4">
    <div class="text-center mb-2"><span class="logo logo-lg" aria-hidden="true"><i></i><i></i><i></i></span></div>
    <h1 class="h4 text-center mb-1">Library Management System</h1>
    <p class="text-muted text-center">Admin login</p>
    <?php show_result($fields, $data); ?>
    <?php if ($posted && !$errors): ?><a class="btn btn-success w-100 mb-3" href="index.php">Go to dashboard</a><?php endif; ?>
    <form method="post" action="login.php" novalidate>
      <label class="form-label" for="username">Username</label>
      <input class="form-control mb-3" id="username" name="username" value="<?= e($data['username']) ?>" autocomplete="username" required>
      <label class="form-label" for="password">Password</label>
      <input class="form-control mb-3" id="password" name="password" type="password" autocomplete="current-password" required>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div></div>
</main>
<?php include 'includes/footer.php'; ?>
