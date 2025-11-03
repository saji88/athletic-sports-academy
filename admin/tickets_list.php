<?php
include("config.php");

// Fetch all tickets
$result = $conn->query("SELECT * FROM tickets ORDER BY id ASC");

// Calculate grand total
$grand_total_query = $conn->query("SELECT SUM(total_amount) AS grand_total FROM tickets");
$grand_total = $grand_total_query->fetch_assoc()['grand_total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🎫 Entry Tickets List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:'Poppins', sans-serif; background:#f8f9fc; padding:30px; }
.card { border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
.table th, .table td { vertical-align: middle; }
tfoot tr th { background-color:#212529; color:white; }
</style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🎫 Entry Tickets List</h2>
    <a href="admin_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
  </div>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Event Name</th>
            <th>Ticket Count</th>
            <th>Price per Ticket (₹)</th>
            <th>Total Amount (₹)</th>
          </tr>
        </thead>
        <tbody>
          <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['event_name']) ?></td>
                <td><?= $row['ticket_count'] ?></td>
                <td>₹<?= number_format($row['ticket_price'],2) ?></td>
                <td>₹<?= number_format($row['total_amount'],2) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-danger">No tickets booked yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>

        <?php if($grand_total > 0): ?>
        <tfoot>
          <tr>
            <th colspan="6" class="text-end">Grand Total (₹)</th>
            <th>₹<?= number_format($grand_total, 2) ?></th>
          </tr>
        </tfoot>
        <?php endif; ?>

      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
