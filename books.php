<?php
$title = 'Books';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Books</h1><a class="btn btn-primary" href="add-book.php">+ Add Book</a>
  </div>
<div class="toolbar mb-2">
  <input type="search" id="q" class="form-control grow" placeholder="Search by title or author" aria-label="Search by title or author">
  <select id="cat" class="form-select" aria-label="Category"></select>
  <select id="sort" class="form-select" aria-label="Sort books"><option value="id">Newest last</option><option value="title">Title A-Z</option><option value="free">Most available</option></select>
  <button type="button" class="btn btn-outline-primary" id="favOnly" aria-pressed="false">♡ Favourites</button>
  <button type="button" class="btn btn-outline-primary" id="availOnly" aria-pressed="false">Available</button>
  <button type="button" class="btn btn-outline-primary" id="view">List view</button>
  <button type="button" class="btn btn-outline-danger" id="selectMode" aria-pressed="false">Select</button>
</div>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
  <span class="small me-auto" id="count"></span>
  <button type="button" class="btn btn-sm btn-danger" id="removeSelected" hidden></button>
  <button type="button" class="btn btn-sm btn-outline-secondary" id="removedList" hidden></button>
</div><div class="row g-3" id="bookshelf"></div><div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="mTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 class="modal-title h5" id="mTitle"></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body" id="mBody"></div></div></div></div>
</main>
<?php include 'includes/footer.php'; ?>
