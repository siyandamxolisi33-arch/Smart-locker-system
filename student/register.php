<?php
session_start();
if (!isset($_SESSION['parent_id'])) {
    header("Location: ../parent/login.php");
    exit();
}
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/db.php');
include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/header.php');

$parentID = $_SESSION['parent_id'];
?>

<div class="container">
  <h2>Register a Student</h2>
  <form method="POST">
    <div class="form-group mb-2">
      <label>Student School Number (6 digits):</label>
      <input type="text" name="studentSchoolNumber" class="form-control" required pattern="\d{6}" maxlength="6">
    </div>
    <div class="form-group mb-2">
      <label>First Name:</label>
      <input type="text" name="studentName" class="form-control" required>
    </div>
    <div class="form-group mb-2">
      <label>Surname:</label>
      <input type="text" name="studentSurname" class="form-control" required>
    </div>
    <div class="form-group mb-2">
      <label>Grade:</label>
      <input type="text" name="studentGrade" class="form-control" required>
    </div>
    <button type="submit" name="register" class="btn btn-success">Register Student</button>
  </form>

  <?php
  if (isset($_POST['register'])) {
    $schoolNo = $_POST['studentSchoolNumber'];
    $name     = $_POST['studentName'];
    $surname  = $_POST['studentSurname'];
    $grade    = $_POST['studentGrade'];

    // Check if studentSchoolNumber already exists
    $check = $conn->query("SELECT * FROM students WHERE studentSchoolNumber = '$schoolNo'");
    if ($check->num_rows > 0) {
        echo "<div class='alert alert-danger mt-3'>That student number is already registered.</div>";
    } else {
        $sql = "INSERT INTO students (studentSchoolNumber, studentName, studentSurname, studentGrade, parentID)
                VALUES ('$schoolNo', '$name', '$surname', '$grade', '$parentID')";

        if ($conn->query($sql)) {
            echo "<div class='alert alert-success mt-3'>Student registered successfully.</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
        }
    }
  }
  ?>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/footer.php'); ?>
 