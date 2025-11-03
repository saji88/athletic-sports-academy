<?php
include("../config.php");

// ✅ Fetch athletes in ascending order by chest_number
$result = $conn->query("SELECT * FROM athletes_detail ORDER BY chest_number ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  

  <meta charset="UTF-8">
  <title>Athletes List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .exit a.btn.btn-secondary {
    padding: 8px 30px 8px 30px;
}
  .exit .mt-3 {
    margin: 30px 0px 30px 0px;
}
  </style>
</head>

<body class="p-3 bg-light">
  <div class="container">
    <h4 class="text-center fw-bold mb-4 text-primary">🏃‍♂️ All Registered Athletes</h4>

    <table class="table table-bordered table-striped table-hover align-middle shadow-sm">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Chest No</th>
          <th>Name</th>
          <th>School</th>
          <th>Phone</th>
          <th>Age</th>
          <th>Gender</th>
          <th>Events</th>
          <th>Photo</th>
          <th>Amount (₹)</th>
          <th>Payment Status</th>
          <th>Created</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          $sn = 1;
          while ($row = $result->fetch_assoc()) {
              // Safe access for all columns
              $chest_number    = $row['chest_number'] ?? '-';
              $name            = $row['name'] ?? '-';
              $school_name     = $row['school_name'] ?? '-';
              $phone           = $row['phonenum'] ?? '-';
              $age             = $row['age'] ?? '-';
              $gender          = $row['gender'] ?? '-';
              $events          = $row['events'] ?? '-';
              $photo           = $row['photo'] ?? '';
              $amount          = $row['amount'] ?? '-';
              $payment_status  = $row['payment_status'] ?? '-';
              $created_at      = !empty($row['created_at']) ? date("d-m-Y H:i", strtotime($row['created_at'])) : '-';

              echo "<tr>
                      <td>{$sn}</td>
                      <td>{$chest_number}</td>
                      <td>{$name}</td>
                      <td>{$school_name}</td>
                      <td>{$phone}</td>
                      <td>{$age}</td>
                      <td>{$gender}</td>
                      <td>{$events}</td>
                      <td>";
              
              if ($photo && file_exists("../{$photo}")) {
                  echo "<img src='../{$photo}' alt='Photo' width='80' height='80' style='border-radius:10px; object-fit:cover;'>";
              } else {
                  echo "-";
              }

              echo    "</td>
                      <td>₹{$amount}</td>
                      <td>{$payment_status}</td>
                      <td>{$created_at}</td>
                    </tr>";
              $sn++;
          }
        } else {
          echo "<tr><td colspan='12' class='text-center'>No athletes found</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <div class=" exit mt-3">
      <a href='admin_dashboard.php' class='btn btn-secondary'>⬅ Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
