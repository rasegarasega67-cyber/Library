<?php
require 'includes/auth.php';
$me = require_member();
$title = 'My Account';

// The member changes their own password
$problem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require '../includes/throttle.php';
    $old = is_string($_POST['old_password'] ?? null) ? $_POST['old_password'] : '';
    $new = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    $again = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
    if (!hash_equals($_SESSION['token'], is_string($_POST['token'] ?? null) ? $_POST['token'] : '')) $problem = 'Session expired. Please try again.';
    elseif ($old === '' || $new === '' || $again === '') $problem = 'Fill all three password boxes.';
    elseif (strlen($new) < 6 || strlen($new) > 72) $problem = 'New password needs 6 to 72 characters.';
    elseif ($new !== $again) $problem = 'The two new passwords do not match.';
    elseif ($new === $old) $problem = 'Choose a password different from the current one.';
    else {
        try {
            $key = attempt_key('change', $me);
            if (!may_try($key)) {
                $problem = 'Too many wrong tries. Wait 5 minutes and try again.';
            } else {
                $saved = run('SELECT password_hash FROM members WHERE id = ?', 'i', num($me))->get_result()->fetch_assoc()['password_hash'];
                $hash = $saved ?: (isset(MEMBERS[$me]) ? DEMO_HASH : '');
                if (!password_verify($old, $hash)) {
                    $problem = 'Current password is wrong.';
                } else {
                    run('UPDATE members SET password_hash = ? WHERE id = ?', 'si', password_hash($new, PASSWORD_DEFAULT), num($me));
                    clear_tries($key);
                    session_regenerate_id(true);
                    $_SESSION['changed'] = true;
                    header('Location: account.php#password');   // a refresh must not send the form again
                    exit;
                }
            }
        } catch (mysqli_sql_exception $ex) {
            $problem = 'Could not change the password. Please try again.';
        }
    }
}
$changed = !empty($_SESSION['changed']);
unset($_SESSION['changed']);
include 'includes/header.php';
?>
<main class="container py-4">
  <p class="crumbs"><a href="index.php">Home</a> / My Account</p>
  <h1 class="page-title">My account</h1>
  <div class="row g-4">
    <aside class="col-lg-4">
      <div class="idcard"><small>CENTRAL LIBRARY · MEMBER CARD</small><?php if (member_record($me)['photo']): ?><img class="idphoto" src="../<?= e(member_record($me)['photo']) ?>" alt="My photo"><?php endif; ?><strong><?= e(member_record($me)['name']) ?></strong><em><?= e($me) ?></em><i id="barcode" aria-hidden="true"></i></div>
      <div class="box mt-3" id="totals"></div>
    </aside>
    <div class="col-lg-8">
      <div class="tabs" role="tablist">
        <button type="button" role="tab" data-tab="loans" class="on">Loans</button>
        <button type="button" role="tab" data-tab="requests">Requests</button>
        <button type="button" role="tab" data-tab="history">History</button>
      </div>
      <div class="box table-responsive" id="tabBody"></div>
      <form method="post" action="account.php#password" class="box mt-3 p-3" id="password" novalidate>
        <h2 class="h5">Change password</h2>
        <?php if ($changed): ?><div class="alert alert-success py-2">Password changed. Use the new one next time you sign in.</div><?php endif; ?>
        <?php if ($problem): ?><div class="alert alert-danger py-2"><?= e($problem) ?></div><?php endif; ?>
        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
        <?php foreach (['old_password' => ['Current password', 'current-password'], 'new_password' => ['New password (6+ characters)', 'new-password'], 'confirm_password' => ['Type the new password again', 'new-password']] as $name => [$label, $auto]): ?>
        <label class="form-label" for="<?= $name ?>"><?= $label ?></label>
        <input class="form-control mb-3 pw" type="password" id="<?= $name ?>" name="<?= $name ?>" autocomplete="<?= $auto ?>">
        <?php endforeach; ?>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="showPw" onchange="document.querySelectorAll('.pw').forEach(p => p.type = this.checked ? 'text' : 'password')"><label class="form-check-label" for="showPw">Show passwords</label></div>
        <button type="submit" class="btn btn-ink">Change password</button>
        <p class="small text-secondary mt-2 mb-0">Forgot your password? Ask the librarian to set a new one.</p>
      </form>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
