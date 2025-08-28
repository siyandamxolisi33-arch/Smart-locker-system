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
  <h2>Your Registered Students & Locker Status</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Student Name</th>
        <th>Grade</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT s.studentName, s.studentSurname, s.studentGrade,
                     COALESCE(l.Status, 'assigned') AS LockerStatus
              FROM students s
              LEFT JOIN locker l ON s.studentSchoolNumber = l.studentSchoolNumber
              WHERE s.parentID = '$parentID'";

      $result = $conn->query($sql);
      if ($result->num_rows === 0) {
          echo "<tr><td colspan='3'>No students linked to your account yet.</td></tr>";
      } else {
          while ($row = $result->fetch_assoc()) {
              $fullName = $row['studentName'] . ' ' . $row['studentSurname'];
              $grade = $row['studentGrade'];
              $status = ucfirst($row['LockerStatus']);
              echo "<tr>
                      <td>$fullName</td>
                      <td>$grade</td>
                      <td><span class='badge bg-info'>$status</span></td>
                    </tr>";
          }
      }
      ?>
    </tbody>
  </table>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/smart-school-locker-booking-registration/includes/footer.php'); ?>
