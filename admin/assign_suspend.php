<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include('../includes/db.php');
include('../includes/header.php');

// Handle Assign or Suspend actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentID = intval($_POST['studentSchoolNumber']);
    $action = $_POST['action'];

    if ($action === 'assign') {
        // Assign the next available locker
        $locker = $conn->query("SELECT lockersID FROM locker WHERE Status IS NULL OR Status='available' LIMIT 1");
        if ($locker && $locker->num_rows > 0) {
            $lockerRow = $locker->fetch_assoc();
            $lockerID = $lockerRow['lockersID'];

            // Update locker table
            $conn->query("UPDATE locker SET Status='assigned', studentSchoolNumber=$studentID WHERE lockersID=$lockerID");

            // Update bookings
            $conn->query("UPDATE bookings SET lockersID=$lockerID WHERE studentSchoolNumber=$studentID");
            echo "<div class='alert alert-success'>Locker assigned successfully to Student $studentID.</div>";
        } else {
            echo "<div class='alert alert-danger'>No available lockers to assign.</div>";
        }
    } elseif ($action === 'suspend') {
        // Suspend the student's locker booking
        $conn->query("UPDATE locker SET Status='suspended' WHERE studentSchoolNumber=$studentID");
        $conn->query("UPDATE bookings SET lockersID=NULL WHERE studentSchoolNumber=$studentID");
        echo "<div class='alert alert-warning'>Locker suspended for Student $studentID.</div>";
    }
}

// Fetch students without assigned lockers OR new students not in bookings
$query = "
    SELECT s.studentSchoolNumber, CONCAT(s.studentName, ' ', s.studentSurname) AS fullName, b.lockersID
    FROM students s
    LEFT JOIN bookings b ON s.studentSchoolNumber = b.studentSchoolNumber
    WHERE b.lockersID IS NULL
";
$result = $conn->query($query);
?>

<div class="container mt-5">
  <h2>Assign or Suspend Lockers</h2>
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Student Number</th>
          <th>Full Name</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['studentSchoolNumber']}</td>
                        <td>{$row['fullName']}</td>
                        <td>
                          <form method='POST' style='display:inline;'>
                            <input type='hidden' name='studentSchoolNumber' value='{$row['studentSchoolNumber']}'>
                            <button type='submit' name='action' value='assign' class='btn btn-success btn-sm'>Assign</button>
                          </form>
                          <form method='POST' style='display:inline;'>
                            <input type='hidden' name='studentSchoolNumber' value='{$row['studentSchoolNumber']}'>
                            <button type='submit' name='action' value='suspend' class='btn btn-danger btn-sm'>Suspend</button>
                          </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3' class='text-center'>All students have lockers or no pending records.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
  <a href="dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
</div>

<?php include('../includes/footer.php'); ?>
