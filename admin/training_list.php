<?php
include('config.php');

// Fetch all training athletes
$result = $conn->query("SELECT * FROM training ORDER BY id ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Training Athletes List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .athlete-photo {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
    }
  </style>
</head>
<body class="bg-light">

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🏋️ Training Athletes List</h2>
    <a href="admin_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Photo</th>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Age</th>
            <th>School Name</th>
            <th>Amount (₹)</th>
            <th>Payment Status</th>
            <th>Payment Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td>
                <?php if (!empty($row['photo']) && file_exists("../" . $row['photo'])): ?>
                  <img src="../<?php echo htmlspecialchars($row['photo']); ?>" alt="Photo" width="80" height="80" style="border-radius:8px;">
                <?php else: ?>
                  <span>No Photo</span>
                <?php endif; ?>
              </td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo $row['date_of_birth']; ?></td>
              <td><?php echo $row['age']; ?></td>
              <td><?php echo htmlspecialchars($row['school_name']); ?></td>
              <td>₹<?php echo number_format($row['amount'] ?? 0, 2); ?></td>
              <td>
                <?php if ($row['payment_status'] === 'Paid'): ?>
                  <span class="badge bg-success">Paid</span>
                <?php else: ?>
                  <span class="badge bg-danger">Pending</span>
                <?php endif; ?>
              </td>
              <td><?php echo $row['payment_date'] ?: '-'; ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
