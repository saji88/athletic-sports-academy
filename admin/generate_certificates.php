<?php
include("config.php");

// Fetch all athletes
$result = $conn->query("SELECT id, chest_number, name, school_name, events FROM athletes_detail ORDER BY chest_number ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Athletes List & Certificates</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; background: #f8f9fc; padding: 40px; }
.card { border-radius: 15px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); background: #fff; }
.btn-certificate { background: #007bff; color: #fff; border-radius: 6px; padding: 5px 15px; transition: 0.2s; }
.btn-certificate:hover { background: #0056b3; color: #fff; }
</style>
</head>
<body>
<div class="container">
  <div class="card">
    <h2 class="mb-4">🏅 Athletes List</h2>

    <!-- Generate All Certificates Button -->
    <div class="mb-3">
      <a href="certificate.php?all=true" target="_blank" class="btn btn-success">🎖 Generate All Certificates</a>
    </div>

    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Chest Number</th>
          <th>Name</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['chest_number'] ?? 'Not assigned' ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td>
                <?php if(!empty($row['chest_number'])): ?>
                  <a href="certificate.php?chest=<?= $row['chest_number'] ?>" target="_blank" class="btn btn-certificate">🎖 Generate Certificate</a>
                <?php else: ?>
                  <span class="text-danger">Chest Number Required</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="text-center text-danger">No athletes found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
    <a href="admin_dashboard.php" class="btn btn-secondary mt-3">⬅ Back to Dashboard</a>
  </div>
</div>
</body>
</html>
