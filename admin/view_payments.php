<?php
session_start();
include('../includes/db.php');
include('../includes/header.php');

if (isset($_GET['verify'])) {
    $id = intval($_GET['verify']);
    $conn->query("UPDATE payments SET PaymentStatus = 'verified' WHERE PaymentID = $id");
}
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    $conn->query("UPDATE payments SET PaymentStatus = 'rejected' WHERE PaymentID = $id");
}
?>

<div class="container">
  <h2>Uploaded Payment Proofs</h2>
  <table class="table table-bordered">
    <thead class="table-light">
      <tr>
        <th>Student No.</th>
        <th>File</th>
        <th>Status</th>
        <th>Uploaded</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT * FROM payments";
      $result = $conn->query($sql);
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
              <td>{$row['studentSchoolNumber']}</td>
              <td><a href='../{$row['FilePath']}' target='_blank'>View</a></td>
              <td>{$row['PaymentStatus']}</td>
              <td>{$row['UploadDate']}</td>
              <td>
                <a href='view_payments.php?verify={$row['PaymentID']}' class='btn btn-sm btn-success'>Verify</a>
                <a href='view_payments.php?reject={$row['PaymentID']}' class='btn btn-sm btn-danger'>Reject</a>
              </td>
            </tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include('../includes/footer.php'); ?>
