<?php
require 'includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
    $_SESSION = [];
    session_destroy();
}
header('Location: login.php');
