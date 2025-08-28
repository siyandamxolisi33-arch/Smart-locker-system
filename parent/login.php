<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/db.php');
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/header.php');

$error = "";

if (isset($_POST['login'])) {
    $email = strtolower(trim($_POST['parent_email'])); // Convert to lowercase and trim$_POST['parent_email'];
    $password = trim($_POST['parent_pass']); //$_POST['parent_pass'];

    $sql = "SELECT * FROM parent WHERE LOWER(parentEmail) = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $parent = $result->fetch_assoc();
        if ($password === trim($parent['password'])) {
            $_SESSION['parent_id'] = $parent['parentID'];
            $_SESSION['parent_name'] = $parent['parentName'];
            header("Location: ../student/register.php");
            exit();
        } elseif ($result->num_rows > 1) {
          $error = "Duplicate email found. Please contact support.";
      } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Parent not found.";
    }
}
?>

<div class="container">
  <h2>Parent Login</h2>
  <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
  <form method="POST" autocomplete="off">
    <div class="form-group mb-3">
      <label>Email Address:</label>
      <input type="email" name="parent_email" class="form-control" required autocomplete="off">
    </div>
    <div class="form-group mb-3">
      <label>Password:</label>
      <input type="password" name="parent_pass" class="form-control" required autocomplete="new-password">
    </div>
    <button type="submit" name="login" class="btn btn-primary">Login</button>
  </form>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/footer.php'); ?>

