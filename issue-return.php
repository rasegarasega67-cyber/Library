<?php
$title = 'Issue / Return';
require 'includes/auth.php';
include 'includes/validate.php';
$fields = ['member' => 'Member', 'book' => 'Book', 'issue_date' => 'Issue date', 'due_date' => 'Due date'];
$data = ['member' => '', 'book' => '', 'issue_date' => date('Y-m-d'), 'due_date' => date('Y-m-d', strtotime('+14 days'))];
if ($posted) {
    $data = required($fields);
    if (!isset($errors['member']) && !preg_match('/^M[0-9]{3,}$/', $data['member'])) $errors['member'] = 'Choose a member from the list.';
    if (!isset($errors['book']) && !preg_match('/^B[0-9]{3,}$/', $data['book'])) $errors['book'] = 'Choose a book from the list.';
    foreach (['issue_date', 'due_date'] as $key) {
        if (!isset($errors[$key]) && !valid_date($data[$key])) $errors[$key] = $fields[$key] . ' is not a valid date.';
    }
    if (!isset($errors['issue_date']) && $data['issue_date'] > date('Y-m-d')) $errors['issue_date'] = 'Issue date cannot be in the future.';
    if (!isset($errors['issue_date']) && !isset($errors['due_date']) && $data['due_date'] <= $data['issue_date']) $errors['due_date'] = 'Due date must be after the issue date.';
    if (!token_ok()) $errors['token'] = 'Session expired. Please submit again.';
    if (!$errors) {
        require 'db.php';
        try {
            $book = num($data['book']);
            $row = run('SELECT quantity - (SELECT COUNT(*) FROM issues WHERE book_id = books.id AND returned IS NULL) AS free_copies FROM books WHERE id = ? AND removed = 0', 'i', $book)->get_result()->fetch_assoc();
            $who = num($data['member']);
            if (!run('SELECT 1 FROM members WHERE id = ? AND removed = 0', 'i', $who)->get_result()->fetch_row()) $errors['member'] = 'This member is not active.';
            elseif (run('SELECT 1 FROM issues WHERE member_id = ? AND book_id = ? AND returned IS NULL', 'ii', $who, $book)->get_result()->fetch_row()) $errors['book'] = 'This member already has this book.';
            elseif (!$row || $row['free_copies'] < 1) $errors['book'] = 'No copy of this book is available.';
            else run('INSERT INTO issues (member_id, book_id, issued, due) VALUES (?, ?, ?, ?)', 'iiss', num($data['member']), $book, $data['issue_date'], $data['due_date']);
        } catch (mysqli_sql_exception $ex) {
            $errors['db'] = 'Could not issue the book. Check the member and MySQL.';
        }
    }
}
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Issue / Return</h1>
  </div>
<div class="mb-3"><div class="card shadow-sm"><div class="card-header fw-semibold">Issue a book</div><div class="card-body"><?php show_result($fields, $data); ?><form id="issueForm" method="post" action="issue-return.php" novalidate class="row g-3"><input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']) ?>"><div class="col-md-6 col-lg-3"><label class="form-label" for="member">Member</label><select class="form-select" id="member" name="member" data-old="<?= $errors ? e($data['member']) : '' ?>" required><option value="">Choose...</option></select></div><div class="col-md-6 col-lg-3"><label class="form-label" for="book">Book</label><select class="form-select" id="book" name="book" data-old="<?= $errors ? e($data['book']) : '' ?>" required><option value="">Choose...</option></select></div><div class="col-md-6 col-lg-3"><label class="form-label" for="issue_date">Issue date</label><input class="form-control" id="issue_date" name="issue_date" type="date" value="<?= e($data['issue_date']) ?>"></div><div class="col-md-6 col-lg-3"><label class="form-label" for="due_date">Due date</label><input class="form-control" id="due_date" name="due_date" type="date" value="<?= e($data['due_date']) ?>"></div><div class="col-12"><button type="submit" class="btn btn-primary">Issue book</button></div></form></div></div></div><div class="card shadow-sm"><div class="card-header fw-semibold">Issue and return records</div><div class="card-body"><input type="search" id="q" class="form-control mb-3" placeholder="Search member or book" aria-label="Search member or book"><div class="d-flex flex-wrap gap-2 mb-3" id="filters"></div><table class="table table-hover align-middle mb-0 stack"><thead><tr><th>No.</th><th>Member</th><th>Book</th><th>Issued</th><th>Due</th><th>Returned</th><th>Fine</th><th>Status</th><th>Action</th></tr></thead><tbody id="issues"></tbody></table></div></div>
</main>
<?php include 'includes/footer.php'; ?>
