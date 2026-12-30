<?php $page = basename($_SERVER['PHP_SELF']); ?>
<nav class="navbar navbar-expand-lg sticky-top topbar" data-bs-theme="dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><span class="logo" aria-hidden="true"><i></i><i></i><i></i></span> Library MS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Toggle menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto"><li class="nav-item"><a class="nav-link<?= $page === 'index.php' ? ' active' : '' ?>" href="index.php">Dashboard</a></li><li class="nav-item"><a class="nav-link<?= $page === 'books.php' ? ' active' : '' ?>" href="books.php">Books</a></li><li class="nav-item"><a class="nav-link<?= $page === 'add-book.php' ? ' active' : '' ?>" href="add-book.php">Add Book</a></li><li class="nav-item"><a class="nav-link<?= $page === 'members.php' ? ' active' : '' ?>" href="members.php">Members</a></li><li class="nav-item"><a class="nav-link<?= $page === 'staff.php' ? ' active' : '' ?>" href="staff.php">Staff</a></li><li class="nav-item"><a class="nav-link<?= $page === 'issue-return.php' ? ' active' : '' ?>" href="issue-return.php">Issue / Return</a></li><li class="nav-item"><a class="nav-link<?= $page === 'overdue.php' ? ' active' : '' ?>" href="overdue.php">Overdue</a></li></ul>
      <button type="button" class="btn btn-ghost btn-sm my-2 my-lg-0 me-lg-2" id="theme">Dark mode</button>
      <a class="btn btn-light btn-sm my-2 my-lg-0 ms-2 ms-lg-0" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
