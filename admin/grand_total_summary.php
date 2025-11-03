<?php
include("config.php");

// --- Totals ---
$event_total = $conn->query("SELECT SUM(amount) AS total FROM athletes_detail")->fetch_assoc()['total'] ?? 0;
$training_total = $conn->query("SELECT SUM(amount) AS total FROM training")->fetch_assoc()['total'] ?? 0;
$ticket_total = $conn->query("SELECT SUM(total_amount) AS total FROM tickets")->fetch_assoc()['total'] ?? 0;
$grand_total = $event_total + $training_total + $ticket_total;

// --- Fetch Event Payments ---
$event_payments = $conn->query("SELECT id, name, amount FROM athletes_detail ORDER BY id DESC");

// --- Fetch Training Payments ---
$training_payments = $conn->query("SELECT id, name, amount FROM training ORDER BY id DESC");

// --- Fetch Ticket Payments ---
$ticket_payments = $conn->query("SELECT id, name, event_name, ticket_count, total_amount, booking_date FROM tickets ORDER BY booking_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>💰 Grand Total Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:'Poppins', sans-serif; background:#f8f9fc; padding:30px; }
.card { border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:20px; }
h4 { margin-bottom:1rem; }
</style>
</head>
<body>

<div class="container">
  <a href="admin_dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

  <!-- Event Payments -->
  <div class="card p-3">
    <h4>🎯 Event Payments</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Amount (₹)</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $event_payments->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>₹<?= number_format($row['amount'], 2) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
        <tfoot>
          <tr class="table-dark">
            <th colspan="2">Total Event Payments</th>
            <th>₹<?= number_format($event_total, 2) ?></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Training Payments -->
  <div class="card p-3">
    <h4>🏋️ Training Payments</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Amount (₹)</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $training_payments->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>₹<?= number_format($row['amount'], 2) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
        <tfoot>
          <tr class="table-dark">
            <th colspan="2">Total Training Payments</th>
            <th>₹<?= number_format($training_total, 2) ?></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Ticket Payments -->
  <div class="card p-3">
    <h4>🎫 Ticket Payments</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Event Name</th>
            <th>Ticket Count</th>
            <th>Amount (₹)</th>
            <th>Booking Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $ticket_payments->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['event_name']) ?></td>
            <td><?= $row['ticket_count'] ?></td>
            <td>₹<?= number_format($row['total_amount'], 2) ?></td>
            <td><?= $row['booking_date'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
        <tfoot>
          <tr class="table-dark">
            <th colspan="4">Total Ticket Payments</th>
            <th colspan="2">₹<?= number_format($ticket_total, 2) ?></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Overall Grand Total -->
  <div class="card p-3 text-center bg-dark text-white">
    <h4>🧾 Overall Grand Total</h4>
    <h2>₹<?= number_format($grand_total, 2) ?></h2>
  </div>
<a href="admin_dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>

</body>
</html>
