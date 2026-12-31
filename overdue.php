<?php
$title = 'Overdue Books';
require 'includes/auth.php';
require 'db.php';

// Books not returned whose due date is before today. Fine is Rs 5 for each late day.
$rows = [];
$dbError = '';
$today = date('Y-m-d');
try {
    $rows = run('SELECT m.id AS member_id, m.name, m.phone, b.title, i.issued, i.due, DATEDIFF(?, i.due) AS days_late
        FROM issues i JOIN members m ON m.id = i.member_id JOIN books b ON b.id = i.book_id
        WHERE i.returned IS NULL AND i.due < ? ORDER BY i.due, i.id', 'ss', $today, $today)->get_result()->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $ex) {
    $dbError = 'Could not read the database.';
}
$totalFine = array_sum(array_column($rows, 'days_late')) * 5;
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Overdue Books</h1><a class="btn btn-primary" href="issue-return.php">Return a book</a>
  </div>
  <div class="card shadow-sm">
    <div class="card-header fw-semibold">Overdue: <?= count($rows) ?> &middot; Fines pending: &#8377;<?= $totalFine ?></div>
    <div class="card-body">
    <?php if ($dbError): ?>
      <div class="alert alert-danger mb-0"><?= htmlspecialchars($dbError) ?></div>
    <?php elseif (!$rows): ?>
      <p class="mb-0">No overdue books.</p>
    <?php else: ?>
      <div class="table-responsive"><table class="table table-hover align-middle mb-0 stack">
        <thead><tr><th>Member ID</th><th>Member</th><th>Phone</th><th>Book</th><th>Issued</th><th>Due date</th><th>Days late</th><th>Fine</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td data-label="Member ID"><?= code('M', $r['member_id']) ?></td>
            <td data-label="Member"><?= htmlspecialchars($r['name']) ?></td>
            <td data-label="Phone"><?= htmlspecialchars($r['phone']) ?></td>
            <td data-label="Book"><?= htmlspecialchars($r['title']) ?></td>
            <td data-label="Issued"><?= date('d-m-Y', strtotime($r['issued'])) ?></td>
            <td data-label="Due date"><?= date('d-m-Y', strtotime($r['due'])) ?></td>
            <td data-label="Days late"><span class="badge text-bg-danger"><?= (int) $r['days_late'] ?></span></td>
            <td data-label="Fine">&#8377;<?= (int) $r['days_late'] * 5 ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
