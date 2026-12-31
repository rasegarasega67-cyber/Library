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
    require_once __DIR__ . '/../../db.php';
    if (!member_active($_SESSION['member'])) {
        unset($_SESSION['member']);
        header('Location: login.php');
        exit;
    }
    return $_SESSION['member'];
}

// The signed-in member's saved name and photo, so admin edits show here too
function member_record($me) {
    static $row = null;
    if ($row === null) {
        require_once __DIR__ . '/../../db.php';
        try {
            $row = run('SELECT name, photo FROM members WHERE id = ?', 'i', num($me))->get_result()->fetch_assoc() ?: [];
        } catch (mysqli_sql_exception $ex) {
            $row = [];
        }
        $row += ['name' => MEMBERS[$me] ?? $me, 'photo' => ''];
    }
    return $row;
}
