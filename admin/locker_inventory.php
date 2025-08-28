<?php 
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include('../includes/db.php');
include('../includes/header.php');

// Handle adding new lockers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade = intval($_POST['locker_grade']);
    $location = $conn->real_escape_string($_POST['locker_location']);

    // Insert new locker as waiting (available)
    $sql = "INSERT INTO locker (grade, Status) VALUES ($grade, 'waiting')";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success'>New locker added successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error adding locker: " . $conn->error . "</div>";
    }
}
?>

<div class="container mt-5">
  <h2>Locker Inventory</h2>

  <!-- Form to add new locker -->
  <form method="POST" class="mb-4">
    <div class="form-row row">
      <div class="col">
        <input type="number" name="locker_grade" class="form-control" placeholder="Grade" required>
      </div>
      <div class="col">
        <input type="text" name="locker_location" class="form-control" placeholder="Location (optional)">
      </div>
      <div class="col">
        <button type="submit" class="btn btn-primary">Add Locker</button>
      </div>
    </div>
  </form>

  <!-- Display all lockers awaiting allocation -->
  <h4>Available Lockers (Awaiting Allocation)</h4>
  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>Locker ID</th>
        <th>Grade</th>
        <th>Status</th>
        <th>Student Assigned</th>
      </tr>
    </thead>
    <tbody>
      <?php
      // Only waiting lockers
      $result = $conn->query("SELECT lockersID, grade, Status, studentSchoolNumber 
                              FROM locker 
                              WHERE Status = 'waiting'
                              ORDER BY grade, lockersID");
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['lockersID']}</td>
                      <td>{$row['grade']}</td>
                      <td>{$row['Status']}</td>
                      <td>" . ($row['studentSchoolNumber'] ?? '—') . "</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='4' class='text-center'>No available lockers at the moment.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include('../includes/footer.php'); ?>
