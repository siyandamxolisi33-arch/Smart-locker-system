<?php
session_start();
include('../includes/db.php');
include('../includes/header.php');

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM administrator WHERE adminEmail = '$email'";
    $result = $conn->query($query);

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['adminID'];
            $_SESSION['admin_name'] = $admin['adminName'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Admin not found.";
    }
}
?>

<div class="container">
  <h2>Admin Login</h2>
  <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
  <form method="POST" autocomplete="off">
    <div class="form-group mb-3">
      <label>Email Address:</label>
      <input type="email" name="email" class="form-control" autocomplete="off" required>
    </div>
    <div class="form-group mb-3">
      <label>Password:</label>
      <input type="password" name="password" class="form-control" autocomplete="new-password" required>
    </div>
    <button type="submit" name="login" class="btn btn-dark">Login</button>
  </form>
</div>

<?php include('../includes/footer.php'); ?>
