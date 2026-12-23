<?php
require 'includes/auth.php';
require_member();
$title = 'Catalogue';
include 'includes/header.php';
?>
<section class="banner cat-banner">
  <div class="container hero">
    <div>
      <p class="crumbs"><a href="index.php">Home</a> / Catalogue</p>
      <h1>Library catalogue</h1>
      <p class="lead-text">Pick a subject, check what is on the shelf and request it from here.</p>
      <div class="bigsearch" role="search"><input type="search" id="find" placeholder="Search by title, author or subject" aria-label="Search the catalogue"></div>
      <div class="facts" id="catFacts"></div>
    </div>
    <div class="stage" id="stage"></div>
  </div>
</section>
<main class="container py-4">
  <div class="chips" id="chips" role="group" aria-label="Filter by subject"></div>
  <div class="toolbar">
    <p id="resultCount" aria-live="polite"></p>
    <div class="form-check"><input type="checkbox" class="form-check-input" id="onlyFree"><label class="form-check-label" for="onlyFree">Available now</label></div>
    <select id="sort" class="form-select form-select-sm" aria-label="Sort by"><option value="title">Title A–Z</option><option value="author">Author A–Z</option><option value="popular">Most borrowed</option></select>
    <div class="views" role="group" aria-label="Layout"><button type="button" data-view="grid" class="on" aria-pressed="true">Grid</button><button type="button" data-view="list" aria-pressed="false">List</button></div>
  </div>
  <select id="cat" hidden></select>
  <div class="row g-3" id="catalog"></div>
</main>
<?php include 'includes/footer.php'; ?>
