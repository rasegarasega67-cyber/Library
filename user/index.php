<?php
require 'includes/auth.php';
$me = require_member();
$title = 'Home';
include 'includes/header.php';
$first = explode(' ', member_record($me)['name'])[0];
?>
<section class="banner">
  <div class="container hero">
    <div>
    <p class="kicker">Welcome back, <?= e($first) ?></p>
    <h1>Find your next book</h1>
    <form action="books.php" method="get" class="bigsearch" role="search">
      <input type="search" name="q" placeholder="Search by title, author or subject" aria-label="Search the catalogue">
      <button type="submit">Search</button>
    </form>
    <div class="facts" id="facts"></div>
    </div>
    <div class="stage" id="stage"></div>
  </div>
</section>
<main class="container py-4">
  <div id="dueAlert"></div>
  <section class="mb-5"><div class="sec-head"><h2>Your current loans</h2><a href="account.php">View account</a></div><div class="row g-3" id="mine"></div></section>
  <section class="mb-5"><div class="sec-head"><h2>Popular in the library</h2><a href="books.php">Full catalogue</a></div><div class="rail" id="popular"></div></section>
  <section><div class="sec-head"><h2>Browse by subject</h2></div><div class="subjects" id="subjects"></div></section>
</main>
<?php include 'includes/footer.php'; ?>
