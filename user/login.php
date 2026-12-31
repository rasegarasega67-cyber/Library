<?php
require 'includes/auth.php';
$id = '';
$errors = [];
if (!empty($_SESSION['member'])) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = strtoupper(trim(is_string($_POST['member_id'] ?? null) ? $_POST['member_id'] : ''));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $token = is_string($_POST['token'] ?? null) ? $_POST['token'] : '';

    if (!hash_equals($_SESSION['token'], $token)) $errors[] = 'Session expired. Please try again.';
    if ($id === '') $errors[] = 'Member ID is required.';
    elseif (!preg_match('/^M[0-9]{3,6}$/', $id)) $errors[] = 'Member ID looks like M001.';
    if ($password === '') $errors[] = 'Password is required.';

    if (!$errors) {
        require '../db.php';
        require '../includes/throttle.php';
        try {
            $key = attempt_key('member', $id);
            if (!may_try($key)) {
                $errors[] = 'Too many wrong tries. Wait 5 minutes and try again.';
            } else {
                $row = run('SELECT password_hash FROM members WHERE id = ? AND removed = 0', 'i', num($id))->get_result()->fetch_assoc();
                // The five sample members keep the demo password until the admin sets one
                $hash = $row ? ($row['password_hash'] ?: (isset(MEMBERS[$id]) ? DEMO_HASH : '')) : '';
                if ($hash && code('M', num($id)) === $id && password_verify($password, $hash)) {
                    clear_tries($key);
                    session_regenerate_id(true);
                    $_SESSION['member'] = $id;
                    header('Location: index.php');
                    exit;
                }
                $errors[] = 'Wrong member ID or password.';
            }
        } catch (mysqli_sql_exception $ex) {
            $errors[] = 'Database error. Start MySQL and run database_update.sql.';
        }
    }
}
$title = 'Member Login';
include 'includes/header.php';
?>
<main class="gate">
  <section class="gate-intro"><h1>Central Library</h1><p>Search the catalogue, request books and keep track of your due dates.</p><ul><li>Live availability of every book</li><li>Instant reply from the librarian</li><li>Due dates and fines in one place</li></ul></section>
  <form method="post" action="login.php" class="gate-card" novalidate>
    <p class="kicker">Member portal</p>
    <h2>Sign in</h2>
    <?php foreach ($errors as $message): ?><div class="alert alert-danger py-2"><?= e($message) ?></div><?php endforeach; ?>
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <label class="form-label" for="member_id">Member ID</label>
    <input class="form-control mb-3" id="member_id" name="member_id" value="<?= e($id) ?>" placeholder="M001" autocomplete="username">
    <label class="form-label" for="password">Password</label>
    <input class="form-control mb-4" id="password" name="password" type="password" autocomplete="current-password">
    <button type="submit" class="btn btn-ink w-100">Sign in</button>
    <p class="small text-center mt-3 mb-0">Use the member ID and password given by the librarian.<br>Demo: M001 to M005, password member123<br><a href="../login.php?role=admin">Admin login</a></p>
  </form>
</main>
<?php include 'includes/footer.php'; ?>
<script src="../eye.js?v=1"></script>
