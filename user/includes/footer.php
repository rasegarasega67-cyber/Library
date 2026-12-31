<?php if (!empty($_SESSION['member'])): ?>
<footer class="site-foot">
  <div class="container row g-4 mx-auto">
    <div class="col-md-5"><h2>Central Library</h2><p>Borrow books, track due dates and send requests to the librarian from one place.</p></div>
    <div class="col-6 col-md-3"><h2>Quick links</h2><a href="books.php">Catalogue</a><a href="account.php">My loans</a><a href="help.php">Borrowing rules</a></div>
    <div class="col-6 col-md-4"><h2>Library hours</h2><p>Monday – Saturday<br>9:00 AM – 6:00 PM<br>Sunday closed</p></div>
    <p class="col-12 legal">© <?= date('Y') ?> Central Library · Student project</p>
  </div>
</footer>
<dialog id="bookBox" aria-label="Book details"></dialog>
<?php endif; ?>
<script src="bg.js?v=8"></script>
<div class="toast-box" id="toast" role="status" aria-live="polite"></div>
<?php if (!empty($_SESSION['member'])): ?>
<?php require_once __DIR__ . '/../../db.php'; data_script($_SESSION['member']); ?>
<script src="../app.js?v=10"></script>
<script src="user.js?v=10"></script>
<script src="live.js?v=7"></script>
<script src="../mobile.js?v=1"></script>
<?php endif; ?>
</body>
</html>
