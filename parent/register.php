<?php
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/db.php');
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/header.php');
?>

<div class="container">
  <h2>Register as a New Parent</h2>
  <form method="POST" autocomplete="off">
    <div class="form-group mb-2">
      <label>13-Digit Parent ID (e.g. SA ID number):</label>
      <input type="text" name="parentID" class="form-control" required pattern="\d{13}" maxlength="13">
    </div>
    <div class="form-group mb-2">
      <label>Title:</label>
      <select name="parentTitle" class="form-control" required>
        <option value="">Select</option>
        <option value="Mr">Mr</option>
        <option value="Mrs">Mrs</option>
        <option value="Ms">Ms</option>
      </select>
    </div>
    <div class="form-group mb-2">
      <label>First Name:</label>
      <input type="text" name="parentName" class="form-control" required>
    </div>
    <div class="form-group mb-2">
      <label>Surname:</label>
      <input type="text" name="parentSurname" class="form-control" required>
    </div>
    <div class="form-group mb-2">
      <label>Phone Number:</label>
      <input type="text" name="parentPhoneNumber" class="form-control" required>
    </div>
    <div class="form-group mb-2">
      <label>Email Address:</label>
      <input type="email" name="parentEmail" class="form-control" required autocomplete="off">
    </div>
    <div class="form-group mb-2">
      <label>Home Address:</label>
      <textarea name="parentHomeAddress" class="form-control" required></textarea>
    </div>
    <div class="form-group mb-2">
      <label>Password:</label>
      <input type="password" name="password" class="form-control" required autocomplete="new-password">
    </div>
    <button type="submit" name="register" class="btn btn-success">Register</button>
  </form>

  <?php
  if (isset($_POST['register'])) {
    $parentID = $_POST['parentID'];
    $email = $_POST['parentEmail'];

    // Check for existing ID or email
    $check = $conn->query("SELECT * FROM parent WHERE parentID = '$parentID' OR parentEmail = '$email'");
    if ($check->num_rows > 0) {
        echo "<div class='alert alert-warning mt-3'>A parent with this ID or email already exists. Please log in instead.</div>";
    } else {
        $sql = "INSERT INTO parent (parentID, parentTitle, parentName, parentSurname, parentPhoneNumber, parentEmail, parentHomeAddress, password)
                VALUES (
                    '$parentID',
                    '{$_POST['parentTitle']}',
                    '{$_POST['parentName']}',
                    '{$_POST['parentSurname']}',
                    '{$_POST['parentPhoneNumber']}',
                    '$email',
                    '{$_POST['parentHomeAddress']}',
                    '{$_POST['password']}'
                )";

        if ($conn->query($sql)) {
            echo "<div class='alert alert-success mt-3'>Registration successful! You may now log in.</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
        }
    }
  }
  ?>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/footer.php'); ?>

