<?php
include("config.php");

// Fetch all schools
$result = $conn->query("SELECT DISTINCT school_name FROM athletes_detail ORDER BY school_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Schools List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">
<div class="container">
  <h3 class="text-center mb-4">🏫 All Schools</h3>
  <table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>id</th>
        <th>School Name</th>
        <th>Total Athletes</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result->num_rows > 0) {
          $i = 1;
          while ($row = $result->fetch_assoc()) {
              // Count athletes per school
              $school = $row['school_name'];
              $count = $conn->query("SELECT COUNT(*) as total FROM athletes_detail WHERE school_name='$school'")->fetch_assoc()['total'];
              echo "<tr>
                      <td>$i</td>
                      <td>$school</td>
                      <td>$count</td>
                    </tr>";
              $i++;
          }
      } else {
          echo "<tr><td colspan='3' class='text-center'>No schools found</td></tr>";
      }
      ?>
    </tbody>
  </table>
  <a href="admin_dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>
</body>
</html>
