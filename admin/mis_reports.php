<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include('../includes/db.php');
include('../includes/header.php');

// Helper function
function getCount($conn, $query) {
    $result = $conn->query($query);
    if (!$result) {
        die("Query Failed: " . $conn->error);
    }
    return $result->fetch_assoc()['total'];
}

// Default grades
$selectedGrades = ['Grade 8', 'Grade 11'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['grades'])) {
    $selectedGrades = $_POST['grades'];
}

// Sanitize and prepare grade list for SQL
$gradeList = "'" . implode("','", array_map([$conn, 'real_escape_string'], $selectedGrades)) . "'";

// Fetch counts
$totalStudents = getCount($conn, "SELECT COUNT(*) AS total FROM students");
$totalLockers = getCount($conn, "SELECT COUNT(*) AS total FROM locker");
$assignedLockers = getCount($conn, "SELECT COUNT(*) AS total FROM locker WHERE Status = 'assigned'");

$lockerBookingsJanToJun = getCount($conn, "
  SELECT COUNT(*) AS total 
  FROM bookings 
  WHERE lockerUsageDate BETWEEN '2026-01-01' AND '2026-06-30'
");

$usageBySelectedGrades = getCount($conn, "
  SELECT COUNT(*) AS total 
  FROM bookings 
  WHERE studentGrade IN ($gradeList) 
  AND lockerUsageDate BETWEEN '2026-01-01' AND '2026-06-30'
");
?>

<div class="container mt-5">
  <h2>Management Information System (MIS) Dashboard</h2>
  <div class="row mt-4">

    <div class="col-md-4">
      <div class="card border-primary mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Total Students</h5>
          <p class="display-6"><?php echo $totalStudents; ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card border-success mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Total Lockers</h5>
          <p class="display-6"><?php echo $totalLockers; ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card border-info mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Assigned Lockers</h5>
          <p class="display-6"><?php echo $assignedLockers; ?></p>
        </div>
      </div>
    </div>

   <div class="row mt-4 align-items-stretch">
  <!-- Locker Bookings Card -->
  <div class="col-md-4 d-flex">
    <div class="card border-dark mb-3 flex-fill">
      <div class="card-body text-center">
        <h5 class="card-title">Locker Bookings (Jan–Jun 2026)</h5>
        <p class="display-6"><?php echo $lockerBookingsJanToJun; ?></p>
      </div>
    </div>
  </div>

  <!-- Grade Usage Card -->
  <div class="col-md-8 d-flex">
    <div class="card border-primary mb-3 flex-fill">
      <div class="card-body text-center d-flex flex-column justify-content-between">
        <div>
          <h5 class="card-title">
            Locker Usage for <?php echo implode(', ', $selectedGrades); ?> (Jan–Jun 2026)
          </h5>
          <p class="display-6"><?php echo $usageBySelectedGrades; ?></p>
        </div>
        <form method="POST" class="mt-3">
          <label class="form-label">Select Grades:</label><br>
          <?php
          $grades = ['Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'];
          foreach ($grades as $grade) {
            $checked = in_array($grade, $selectedGrades) ? 'checked' : '';
            echo "<div class='form-check form-check-inline'>
                    <input class='form-check-input' type='checkbox' name='grades[]' value='$grade' $checked>
                    <label class='form-check-label'>$grade</label>
                  </div>";
          }
          ?>
          <br><button type="submit" class="btn btn-sm btn-outline-primary mt-2">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php
// Fetch detailed locker booking data
$bookingQuery = "
  SELECT 
    s.studentSchoolNumber,
    CONCAT(s.studentName, ' ', s.studentSurname) AS fullName,
    b.lockersID,
    b.studentGrade
  FROM bookings b
  JOIN students s ON b.studentSchoolNumber = s.studentSchoolNumber
  ORDER BY b.studentGrade, fullName
";

$bookingResult = $conn->query($bookingQuery);
?>

<div class="container mt-5">
  <h4>Locker Booking Details</h4>
  <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
    <table class="table table-bordered table-striped mb-0">
      <thead class="table-dark">
        <tr>
          <th>Student Number</th>
          <th>Full Name</th>
          <th>Locker ID</th>
          <th>Grade</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($bookingResult && $bookingResult->num_rows > 0) {
          while ($row = $bookingResult->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['studentSchoolNumber']}</td>
                    <td>{$row['fullName']}</td>
                    <td>" . ($row['lockersID'] ?? '—') . "</td>
                    <td>{$row['studentGrade']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='4' class='text-center'>No booking data available.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

 
  <a href="dashboard.php" class="btn btn-primary mt-3">Back to Admin Dashboard</a>
</div>

<?php include('../includes/footer.php'); ?>
