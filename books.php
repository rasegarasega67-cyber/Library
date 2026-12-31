<?php
$title = 'Books';
require 'includes/auth.php';
require 'db.php';
require 'includes/actions.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Records saved in MySQL
$rows = [];
$dbError = '';
try {
    $rows = db()->query('SELECT * FROM books ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $ex) {
    $dbError = 'Could not read the database. Check that MySQL is running and library_db is imported.';
}
?>
<main class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Books</h1><a class="btn btn-primary" href="add-book.php">+ Add Book</a>
  </div>
<?php show_flash(); ?>
<div class="card shadow-sm mb-4">
  <div class="card-header fw-semibold">Books saved in database (<span id="savedCount"><?= count(array_filter($rows, fn($r) => !$r['removed'])) ?></span>)</div>
  <div class="card-body">
    <?php if ($dbError): ?>
      <div class="alert alert-danger mb-0"><?= htmlspecialchars($dbError) ?></div>
    <?php elseif (!$rows): ?>
      <p class="mb-0">No books saved yet.</p>
    <?php else: ?>
      <div class="table-responsive"><table class="table table-hover align-middle mb-0 stack js-table" data-server="books">
        <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Category</th><th>Copies</th><th>Shelf</th><th>Added on</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr data-id="<?= (int) $row['id'] ?>"<?= $row['removed'] ? ' data-removed' : '' ?>><?php foreach (['id', 'title', 'author', 'isbn', 'category', 'quantity', 'shelf', 'added_on'] as $col): ?><td><?= htmlspecialchars($row[$col]) ?></td><?php endforeach; ?><td><?php action_buttons('book', $row['id'], $row['title']); ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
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
</div><div class="row g-3" id="bookshelf" data-token="<?= htmlspecialchars($_SESSION['token']) ?>"></div><div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="mTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 class="modal-title h5" id="mTitle"></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body" id="mBody"></div></div></div></div>
</main>
<script src="table-tools.js?v=5"></script>
<?php include 'includes/footer.php'; ?>
