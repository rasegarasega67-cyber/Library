<?php
$title = 'Add Book';
require 'includes/auth.php';
include 'includes/validate.php';

include 'includes/book-rules.php';
require 'includes/upload.php';

$data = array_fill_keys(array_keys($fields), '');
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_book($fields, $categories, $data, $errors);
    if (!token_ok()) $errors['token'] = $dbError = 'Session expired. Please submit again.';

    // Cover picture is optional
    $file = $_FILES['cover'] ?? null;
    $ext = '';
    if (cover_chosen($file)) {
        $coverError = '';
        $ext = check_cover($file, $coverError);
        if (!$ext) $errors['cover'] = $coverError;
    } elseif (!$_POST && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $errors['cover'] = 'The picture must be smaller than 2 MB.';
    }

    // 3. Save to MySQL with a prepared statement
    if (!$errors) {
        require 'db.php';
        $img = $ext ? save_cover($file, $ext) : '';
        try {
            if ($ext && !$img) throw new RuntimeException('Cover not saved');
            $stmt = db()->prepare('INSERT INTO books (title, author, isbn, category, publisher, quantity, shelf, added_on, supplier_phone, img) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $qty = (int) $data['quantity'];
            $stmt->bind_param('sssssissss', $data['title'], $data['author'], $data['isbn'], $data['category'], $data['publisher'], $qty, $data['shelf'], $data['added_on'], $data['phone'], $img);
            $stmt->execute();
            $success = true;
        } catch (RuntimeException $ex) {   // also catches database errors
            if ($img) @unlink(__DIR__ . '/' . $img);
            $dbError = $ex->getCode() === 1062 ? 'A book with this ISBN is already saved.' : 'Could not save the book. Check that MySQL is running and library_db is imported.';
        }
    }
    if ($success) {
        $saved = ['type' => 'book', 'title' => $data['title'], 'author' => $data['author'], 'cat' => $data['category'], 'total' => (int) $data['quantity']];
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <h1 class="h3 mb-4">Add Book</h1>
  <div class="row justify-content-center">
    <div class="col-lg-9">

      <?php if ($errors): ?>
        <div class="alert alert-danger">Please correct the fields marked below.</div>
      <?php endif; ?>

      <?php if (!empty($dbError)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($dbError) ?></div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="card mb-3 border-success">
          <div class="card-header fw-semibold text-success">Book saved to the database successfully</div>
          <div class="card-body">
            <table class="table mb-0">
              <?php foreach ($fields as $key => [$label]): ?>
                <tr><th><?= $label ?></th><td class="text-break"><?= htmlspecialchars($data[$key]) ?></td></tr>
              <?php endforeach; ?>
            </table>
            <div class="d-flex flex-column flex-sm-row gap-2 mt-3">
              <a class="btn btn-primary" href="books.php">&larr; Back to Books</a>
              <a class="btn btn-outline-secondary" href="add-book.php">Add another book</a>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!$success): ?>
      <div class="card">
        <div class="card-header fw-semibold">Book details</div>
        <div class="card-body">
          <form id="bookForm" class="row g-3" method="post" action="add-book.php" enctype="multipart/form-data" novalidate>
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
              <div class="col-12">
                <label class="form-label" for="cover">Book cover (JPG or PNG, under 2 MB)</label>
                <input class="form-control<?= isset($errors['cover']) ? ' is-invalid' : '' ?>" type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png">
                <div class="invalid-feedback"><?= htmlspecialchars($errors['cover'] ?? '') ?></div>
              </div>
            <div class="col-12 d-flex flex-column flex-sm-row gap-2">
              <button type="submit" class="btn btn-primary">Save book</button>
              <a class="btn btn-outline-secondary" href="add-book.php">Clear</a>
            </div>
          </form>
        </div>
      </div>
      <?php endif; ?>

    </div>
    <?php if ($success && !empty($img)): ?>
      <div class="col-8 col-sm-5 col-lg-3"><?php side_photo($img, 'Book cover'); ?></div>
    <?php endif; ?>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
