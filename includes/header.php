<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (basename($_SERVER['PHP_SELF']) !== 'login.php' && empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?> | Library Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/cerulean/bootstrap.min.css" rel="stylesheet">
<link href="style.css?v=10" rel="stylesheet">
<link href="mobile.css?v=1" rel="stylesheet">
<script src="search.js"></script>
</head>
<body class="<?= $bodyClass ?? '' ?>">
