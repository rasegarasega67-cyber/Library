<?php
$title = 'View Book';
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';

$row = run('SELECT * FROM books WHERE id = ?', 'i', (int) ($_GET['id'] ?? 0))->get_result()->fetch_assoc();
if (!$row) { flash('danger', 'Book not found.'); header('Location: books.php'); exit; }

$labels = ['title' => 'Book title', 'author' => 'Author', 'isbn' => 'ISBN', 'category' => 'Category', 'publisher' => 'Publisher',
    'quantity' => 'Number of copies', 'shelf' => 'Shelf number', 'added_on' => 'Date added', 'supplier_phone' => 'Supplier phone'];
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <h1 class="h3 mb-4">Book details</h1>
  <div class="card"><div class="card-body">
    <div class="row g-4">
      <?php if (!empty($row['img'])): ?>
      <div class="col-md-4 col-lg-3 order-md-2 text-center"><?php side_photo($row['img'], 'Book cover'); ?></div>
      <?php endif; ?>
      <div class="col-md order-md-1">
    <table class="table">
      <?php foreach ($labels as $col => $label): ?>
        <tr><th><?= $label ?></th><td class="text-break"><?= htmlspecialchars($row[$col]) ?></td></tr>
      <?php endforeach; ?>
    </table>
      </div>
    </div>
    <a class="btn btn-primary" href="edit-book.php?id=<?= (int) $row['id'] ?>">Edit</a>
    <a class="btn btn-outline-secondary" href="books.php">Back</a>
  </div></div>
</main>
<?php include 'includes/footer.php'; ?>
