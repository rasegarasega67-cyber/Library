<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
function e($text) { return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'); }

// Demo accounts until the database is added. Password for all: member123
const DEMO_HASH = '$2y$10$Vwyt3cWEht34eSV4EKgAWOe8wk9OkMMPc1f1DI8Q.RNRpWDh5a9Aq';
const MEMBERS = ['M001' => 'Aarav Sharma', 'M002' => 'Priya Nair', 'M003' => 'Rohan Das', 'M004' => 'Sneha Iyer', 'M005' => 'Imran Khan'];

if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(16));

function require_member() {
    if (empty($_SESSION['member'])) { header('Location: login.php'); exit; }
    return $_SESSION['member'];
}
