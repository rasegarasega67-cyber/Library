<?php
$title = 'Add Book';
include 'includes/validate.php';

// field => [label, input type, column class]
$fields = [
    'title'     => ['Book title', 'text', 'col-md-6'],
    'author'    => ['Author', 'text', 'col-md-6'],
    'isbn'      => ['ISBN', 'text', 'col-md-6'],
    'category'  => ['Category', 'select', 'col-md-6'],
    'publisher' => ['Publisher', 'text', 'col-md-4'],
    'quantity'  => ['Number of copies', 'number', 'col-md-4'],
    'shelf'     => ['Shelf number', 'text', 'col-md-4'],
    'added_on'  => ['Date added', 'date', 'col-md-6'],
    'phone'     => ['Supplier phone', 'tel', 'col-md-6'],
];
$categories = ['Programming', 'Database', 'Web', 'Computer Science', 'Biography', 'Other'];

$data = array_fill_keys(array_keys($fields), '');
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. No empty values
    foreach ($fields as $key => [$label]) {
        $value = $_POST[$key] ?? '';
        $data[$key] = is_string($value) ? trim($value) : '';
        if ($data[$key] === '') {
            $errors[$key] = "$label is required.";
        }
    }

    // 2. Field checks
    if (!isset($errors['isbn']) && !preg_match('/^[0-9-]{10,17}$/', $data['isbn'])) {
        $errors['isbn'] = 'ISBN must be 10 to 17 digits or hyphens.';
    }
    if (!isset($errors['category']) && !in_array($data['category'], $categories, true)) {
        $errors['category'] = 'Choose a category from the list.';
    }
    if (!isset($errors['quantity']) && filter_var($data['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $errors['quantity'] = 'Copies must be 1 or more.';
    }
    if (!isset($errors['phone']) && !preg_match('/^[6-9][0-9]{9}$/', $data['phone'])) {
        $errors['phone'] = 'Enter a valid 10-digit mobile number.';
    }
    if (!isset($errors['added_on'])) {
        date_default_timezone_set('Asia/Kolkata');
        $date = DateTime::createFromFormat('Y-m-d', $data['added_on']);
        if (!$date || $date->format('Y-m-d') !== $data['added_on'] || $data['added_on'] > date('Y-m-d')) {
            $errors['added_on'] = 'Enter a valid date that is not in the future.';
        }
    }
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
