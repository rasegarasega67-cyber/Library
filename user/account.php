<?php
require 'includes/auth.php';
$me = require_member();
$title = 'My Account';
include 'includes/header.php';
?>
<main class="container py-4">
  <p class="crumbs"><a href="index.php">Home</a> / My Account</p>
  <h1 class="page-title">My account</h1>
  <div class="row g-4">
    <aside class="col-lg-4">
      <div class="idcard"><small>CENTRAL LIBRARY · MEMBER CARD</small><strong><?= e(MEMBERS[$me]) ?></strong><em><?= e($me) ?></em><i id="barcode" aria-hidden="true"></i></div>
      <div class="box mt-3" id="totals"></div>
    </aside>
    <div class="col-lg-8">
      <div class="tabs" role="tablist">
        <button type="button" role="tab" data-tab="loans" class="on">Loans</button>
        <button type="button" role="tab" data-tab="requests">Requests</button>
        <button type="button" role="tab" data-tab="history">History</button>
      </div>
      <div class="box table-responsive" id="tabBody"></div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
