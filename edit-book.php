<?php
$title = 'Edit Book';
require 'includes/auth.php';
include 'includes/validate.php';

include 'includes/book-rules.php';

require 'db.php';
require 'includes/upload.php';

$id = (int) ($_GET['id'] ?? 0);
$row = run('SELECT * FROM books WHERE id = ?', 'i', $id)->get_result()->fetch_assoc();
if (!$row) { flash('danger', 'Book not found.'); header('Location: books.php'); exit; }

// Old values from the database fill the form
$data = [];
foreach (array_keys($fields) as $key) $data[$key] = (string) $row[$key === 'phone' ? 'supplier_phone' : $key];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_book($fields, $categories, $data, $errors, $id);
    if (!token_ok()) $dbError = 'Session expired. Please submit again.';

    $ext = read_photo('photo', $errors);

    if (!$errors && empty($dbError)) {
        try {
            // Copies cannot go below the number currently issued
            $out = run('SELECT COUNT(*) AS n FROM issues WHERE book_id = ? AND returned IS NULL', 'i', $id)->get_result()->fetch_assoc()['n'];
            if ((int) $data['quantity'] < $out) {
                $errors['quantity'] = "$out copies are issued now, so enter $out or more.";
            } else {
                run('UPDATE books SET title = ?, author = ?, isbn = ?, category = ?, publisher = ?, quantity = ?, shelf = ?, added_on = ?, supplier_phone = ? WHERE id = ?',
                    'sssssisssi', $data['title'], $data['author'], $data['isbn'], $data['category'], $data['publisher'], (int) $data['quantity'], $data['shelf'], $data['added_on'], $data['phone'], $id);
                if ($ext && ($img = save_cover($_FILES['photo'], $ext))) {
                    run('UPDATE books SET img = ? WHERE id = ?', 'si', $img, $id);
                    remove_photo($row['img']);
                }
                flash('success', 'Book updated successfully.');
                header('Location: books.php');
                exit;
            }
        } catch (mysqli_sql_exception $ex) {
            $dbError = $ex->getCode() === 1062 ? 'Another book already has this ISBN.' : 'Could not update the book.';
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <h1 class="h3 mb-4">Edit Book</h1>
  <div class="row justify-content-center">
    <div class="col-lg-9">

      <?php if ($errors): ?>
        <div class="alert alert-danger">Please correct the fields marked below.</div>
      <?php endif; ?>

      <?php if (!empty($dbError)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($dbError) ?></div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header fw-semibold">Book details</div>
        <div class="card-body">
          <form id="editForm" data-cover="<?= htmlspecialchars($row['img'] ?? '') ?>" class="row g-3" method="post" action="edit-book.php?id=<?= $id ?>" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']) ?>">
            <?php foreach ($fields as $key => [$label, $type, $col]):
              $invalid = isset($errors[$key]) ? ' is-invalid' : ''; ?>
              <div class="<?= $col ?>">
                <label class="form-label" for="<?= $key ?>"><?= $label ?> *</label>
                <?php if ($type === 'select'): ?>
                  <select class="form-select<?= $invalid ?>" id="<?= $key ?>" name="<?= $key ?>">
                    <option value="">Choose...</option>
                    <?php foreach ($categories as $c): ?>
                      <option<?= $data[$key] === $c ? ' selected' : '' ?>><?= $c ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php else: ?>
                  <input class="form-control<?= $invalid ?>" type="<?= $type ?>" id="<?= $key ?>" name="<?= $key ?>" value="<?= htmlspecialchars($data[$key]) ?>">
                <?php endif; ?>
                <div class="invalid-feedback"><?= htmlspecialchars($errors[$key] ?? '') ?></div>
              </div>
            <?php endforeach; ?>
            <?php photo_input('Book cover'); ?>
            <?php if (!empty($errors['photo'])): ?><div class="col-12 text-danger"><?= htmlspecialchars($errors['photo']) ?></div><?php endif; ?>
            <div class="col-12 d-flex flex-column flex-sm-row gap-2">
              <button type="submit" class="btn btn-primary">Update book</button>
              <a class="btn btn-outline-secondary" href="books.php">Cancel</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
