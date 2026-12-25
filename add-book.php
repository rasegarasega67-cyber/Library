<?php
$title = 'Add Book';
require 'includes/auth.php';
include 'includes/validate.php';

include 'includes/book-rules.php';

$data = array_fill_keys(array_keys($fields), '');
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_book($fields, $categories, $data, $errors);

    // 3. Save to MySQL with a prepared statement
    if (!$errors) {
        require 'db.php';
        try {
            $stmt = db()->prepare('INSERT INTO books (title, author, isbn, category, publisher, quantity, shelf, added_on, supplier_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $qty = (int) $data['quantity'];
            $stmt->bind_param('sssssisss', $data['title'], $data['author'], $data['isbn'], $data['category'], $data['publisher'], $qty, $data['shelf'], $data['added_on'], $data['phone']);
            $stmt->execute();
            $success = true;
        } catch (mysqli_sql_exception $ex) {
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
          </div>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header fw-semibold">Book details</div>
        <div class="card-body">
          <form id="bookForm" class="row g-3" method="post" action="add-book.php" novalidate>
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
            <div class="col-12 d-flex flex-column flex-sm-row gap-2">
              <button type="submit" class="btn btn-primary">Save book</button>
              <a class="btn btn-outline-secondary" href="add-book.php">Clear</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
