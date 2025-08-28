<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/db.php');
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/header.php');
// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<div class="container text-center">
  <h2>Welcome, Admin <?= $_SESSION['admin_name']; ?></h2>
  <p class="lead">Smart High School Locker Booking Admin Panel</p>

  <div class="row mt-4 justify-content-center">
    <div class="col-md-3">
      <a href="mis_reports.php" class="btn btn-warning text-dark w-100 mb-3">MIS Reports</a>
    </div>
    <div class="col-md-3">
      <a href="assign_suspend.php" class="btn btn-danger w-100 mb-3">Assign and Suspend Lockers</a>
    </div>
    <div class="col-md-3">
      <a href="view_payments.php" class="btn btn-success w-100 mb-3">View Payments</a>
    </div>
    <div class="col-md-3">
      <a href="locker_inventory.php" class="btn btn-info text-dark w-100 mb-3">Locker Inventory</a>
    </div>
  </div>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/footer.php'); ?>

