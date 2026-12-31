<?php
$title = 'Admin Login';
$bodyClass = 'login-bg';
session_start();
include 'includes/validate.php';
$fields = ['username' => 'Username'];
$data = ['username' => ''];
if ($posted) {
    $data = required($fields);
    if (!isset($errors['username']) && !preg_match('/^[A-Za-z0-9_.]{3,50}$/', $data['username'])) $errors['username'] = 'Username needs 3 or more letters or numbers.';
    $password = post('password');
    if ($password === '') $errors['password'] = 'Password is required.';
    elseif (strlen($password) < 6) $errors['password'] = 'Password needs at least 6 characters.';
    if (!$errors) {
        require 'db.php';
        require 'includes/throttle.php';
        try {
            $key = attempt_key('admin', $data['username']);
            $allowed = may_try($key);
            $admin = !$allowed ? null : run('SELECT username, password_hash FROM admins WHERE username = ?', 's', $data['username'])->get_result()->fetch_assoc();
            if ($admin && password_verify($password, $admin['password_hash'])) {
                clear_tries($key);
                session_regenerate_id(true);
                $_SESSION['admin'] = $admin['username'];
                header('Location: index.php');
                exit;
            }
            $errors['login'] = $allowed ? 'Wrong username or password.' : 'Too many wrong tries. Wait 5 minutes and try again.';
        } catch (mysqli_sql_exception $ex) {
            $errors['login'] = 'Database error. Start MySQL and run database_update.sql.';
        }
    }
}
$choose = !$posted && ($_GET['role'] ?? '') !== 'admin';
include 'includes/header.php';
?>
<main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
  <div class="card shadow-sm w-100 login-card"><div class="card-body p-4">
    <div class="text-center mb-2"><span class="logo logo-lg" aria-hidden="true"><i></i><i></i><i></i></span></div>
    <h1 class="h4 text-center mb-1">Library Management System</h1>
    <?php if ($choose): ?>
    <p class="text-muted text-center">Who is signing in?</p>
    <a class="btn btn-primary w-100 mb-2" href="login.php?role=admin">Admin login</a>
    <a class="btn btn-outline-primary w-100" href="user/login.php">Member login</a>
    <?php else: ?>
    <p class="text-muted text-center">Admin login</p>
    <?php show_result($fields, $data); ?>
    <form method="post" action="login.php?role=admin" novalidate>
      <label class="form-label" for="username">Username</label>
      <input class="form-control mb-3" id="username" name="username" value="<?= e($data['username']) ?>" autocomplete="username" required>
      <label class="form-label" for="password">Password</label>
      <input class="form-control mb-3" id="password" name="password" type="password" autocomplete="current-password" required>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="small text-center mt-3 mb-0"><a href="login.php">Back to login options</a></p>
    <?php endif; ?>
  </div></div>
</main>
<?php include 'includes/footer.php'; ?>
<script src="eye.js?v=1"></script>
