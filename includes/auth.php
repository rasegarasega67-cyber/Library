<?php
// Admin-only pages: must run before any form is processed
date_default_timezone_set('Asia/Kolkata');
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(16));

// Checks that a POST came from our own form
function token_ok() {
    return is_string($_POST['token'] ?? null) && hash_equals($_SESSION['token'], $_POST['token']);
}
// Message shown once on the next page
function flash($type, $text) { $_SESSION['flash'] = [$type, $text]; }
function show_flash() {
    if (empty($_SESSION['flash'])) return;
    [$type, $text] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    echo '<div class="alert alert-' . $type . '">' . htmlspecialchars($text) . '</div>';
}
