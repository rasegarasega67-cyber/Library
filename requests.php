<?php
// Admin side: book requests sent from the member portal
$title = 'Book Requests';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<main class="container py-4">
  <h1 class="h3 mb-4">Book Requests</h1>
  <div class="card"><div class="card-body table-responsive">
    <table class="table align-middle mb-0"><thead><tr><th>Member</th><th>Book</th><th>Requested</th><th>Issue / Due date</th><th>Status</th><th>Action</th></tr></thead><tbody id="reqRows"></tbody></table>
  </div></div>
</main>
<?php include 'includes/footer.php'; ?>
<script src="requests.js?v=7"></script>
