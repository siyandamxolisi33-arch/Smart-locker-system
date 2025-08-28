<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Smart High School Locker Booking System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">Smart Locker System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <?php if (isset($_SESSION['admin_id'])): ?>
          <!-- Admin Links -->
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/mis_reports.php">MIS Reports</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/assign_suspend.php">Assign / Suspend</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/locker_inventory.php">Locker Inventory</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/view_payments.php">View Payments</a></li>
          <li class="nav-item"><a class="nav-link btn btn-outline-danger ms-2 px-3" href="<?= BASE_URL ?>/logout.php">Logout</a></li>

        <?php elseif (isset($_SESSION['parent_id'])): ?>
          <!-- Parent Links -->
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/parent/dashboard.php">Parent Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/student/register.php">Student Register</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/student/locker_status.php">Locker Status</a></li>
          <li class="nav-item"><a class="nav-link btn btn-outline-danger ms-2 px-3" href="<?= BASE_URL ?>/logout.php">Logout</a></li>

        <?php else: ?>
          <!-- Guest Links (limited to Home + Parent Register) -->
          
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/parent/register.php">Parent Register</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/parent/login.php">Parent Login</a></li>
          <li class="nav-item"><a class="nav-link btn btn-outline-primary ms-2 px-3" href="<?= BASE_URL ?>/admin/login.php">AdminLogin</a></li>  
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

