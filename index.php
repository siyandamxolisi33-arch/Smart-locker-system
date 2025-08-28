<?php
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/db.php');
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/header.php');
?>
<div class="container text-center">
  <h1 class="display-5">Welcome to Smart High School Locker Booking System</h1>
  <p class="lead">Manage student lockers with ease.</p>
  <div class="mt-4">
    <a href="<?= BASE_URL ?>/parent/register.php" class="btn btn-info m-2">Register as Parent</a>
    <a href="<?= BASE_URL ?>/parent/login.php" class="btn btn-light m-2">Parent Login</a>
    <a href="<?= BASE_URL ?>/admin/login.php" class="btn btn-dark m-2">Admin Login</a>
  
  </div>
</div>
<?php include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/footer.php'); ?>
