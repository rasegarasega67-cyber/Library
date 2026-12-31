<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | Central Library</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="user.css?v=9" rel="stylesheet">
<link href="../mobile.css?v=1" rel="stylesheet">
<script src="../search.js"></script>
</head>
<body class="<?= empty($_SESSION['member']) ? 'gate-page' : '' ?>"<?php if (!empty($_SESSION['member'])): ?> data-member="<?= e($_SESSION['member']) ?>"<?php endif; ?>>
<?php if (!empty($_SESSION['member'])): $here = basename($_SERVER['PHP_SELF']); ?>
<div class="topbar"><div class="container"><span>Open Mon – Sat, 9:00 AM – 6:00 PM</span><span>Signed in as <?= e(member_record($_SESSION['member'])['name']) ?> (<?= e($_SESSION['member']) ?>)</span></div></div>
<header class="site-head">
  <div class="container">
    <a class="logo" href="index.php"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M4 7c5-2 9-1 12 2 3-3 7-4 12-2v18c-5-2-9-1-12 2-3-3-7-4-12-2zM16 9v18"/></svg><span>Central Library<small>Member portal</small></span></a>
    <button type="button" class="m-only m-burger" aria-label="Open menu" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    <div class="m-drawer">
    <div class="m-who">Signed in as <?= e(member_record($_SESSION['member'])['name']) ?> (<?= e($_SESSION['member']) ?>)</div>
    <nav aria-label="Main menu">
      <?php foreach (['index.php' => 'Home', 'books.php' => 'Catalogue', 'account.php' => 'My Account', 'help.php' => 'Help'] as $file => $label): ?>
      <a href="<?= $file ?>"<?= $here === $file ? ' class="on" aria-current="page"' : '' ?>><?= $label ?><?php if ($file === 'account.php'): ?> <b id="navCount" hidden></b><?php endif; ?></a>
      <?php endforeach; ?>
    </nav>
    <form method="post" action="logout.php"><input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>"><button class="btn btn-sm btn-outline-secondary">Sign out</button></form>
    </div>
  </div>
</header>
<?php endif; ?>
