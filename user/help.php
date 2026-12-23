<?php
require 'includes/auth.php';
require_member();
$title = 'Help';
include 'includes/header.php';
$faq = [
    'How do I borrow a book?' => 'Open the catalogue, choose a book and press Request. The librarian approves it, and you collect the book from the desk.',
    'How long can I keep a book?' => 'The librarian sets the due date when your request is approved. You can see it under My Account.',
    'What is the late fine?' => 'The fine is ₹5 for each day after the due date.',
    'Can I cancel a request?' => 'Yes. While it is still pending, open My Account, go to Requests and press Cancel.',
    'What if all copies are out?' => 'You can still reserve the book. The librarian can approve it after a copy is returned.',
];
?>
<main class="container py-4">
  <p class="crumbs"><a href="index.php">Home</a> / Help</p>
  <h1 class="page-title">Borrowing rules and help</h1>
  <?php foreach ($faq as $question => $answer): ?>
  <details class="box mb-2"><summary><?= e($question) ?></summary><p class="mb-0 mt-2"><?= e($answer) ?></p></details>
  <?php endforeach; ?>
</main>
<?php include 'includes/footer.php'; ?>
