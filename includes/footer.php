<div class="toast-box" id="toast" role="status" aria-live="polite"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($saved)): ?>
<script>window.SAVED = <?= json_encode($saved + ['token' => uniqid()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<?php endif; ?>
<?php if (!empty($_SESSION['admin']) && basename($_SERVER['PHP_SELF']) !== 'login.php') { require_once __DIR__ . '/../db.php'; data_script(); } ?>
<script src="app.js?v=5"></script>
<script src="fx.js?v=4"></script>
<script src="sidebar.js?v=5"></script>
<script src="notify.js?v=7"></script>
</body>
</html>
