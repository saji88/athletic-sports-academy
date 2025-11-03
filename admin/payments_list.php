<?php 
include("config.php");  

// ✅ Fetch all athletes with payment info (without payment_date)
$result = $conn->query("SELECT id, name, school_name, amount, payment_status, payment_ref
                        FROM athletes_detail
                        ORDER BY payment_status ASC, name ASC");

// ✅ Calculate totals
$totals = $conn->query("
    SELECT 
        SUM(CASE WHEN UPPER(payment_status)='PAID' THEN COALESCE(amount,0) ELSE 0 END) AS total_paid,
        SUM(CASE WHEN UPPER(payment_status)!='PAID' THEN COALESCE(amount,0) ELSE 0 END) AS total_pending,
        SUM(COALESCE(amount,0)) AS grand_total 
    FROM athletes_detail
")->fetch_assoc();

$total_paid    = floatval($totals['total_paid'] ?? 0);
$total_pending = floatval($totals['total_pending'] ?? 0);
$grand_total   = floatval($totals['grand_total'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payments List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">
<div class="container">
  <h3 class="text-center mb-4">💳 Payments List</h3>

  <!-- Totals -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card text-white bg-success mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Total Paid</h5>
          <p class="card-text fs-4">₹<?= number_format($total_paid, 2) ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-warning mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Total Pending</h5>
          <p class="card-text fs-4">₹<?= number_format($total_pending, 2) ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-primary mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Grand Total</h5>
          <p class="card-text fs-4">₹<?= number_format($grand_total, 2) ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Payments Table -->
  <table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>School</th>
        <th>Amount (₹)</th>
        <th>Payment Status</th>
        <th>Payment Ref</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $ref    = $row['payment_ref'] ?? '-';
              $status = strtoupper($row['payment_status']) === 'PAID' ? 'Paid' : 'Pending';
              $rowClass = $status === 'Paid' ? 'table-success' : 'table-warning';

              echo "<tr class='{$rowClass}'>
                      <td>{$row['id']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['school_name']}</td>
                      <td>₹{$row['amount']}</td>
                      <td>{$status}</td>
                      <td>{$ref}</td>
                    </tr>";
          }
          // Add grand total row
          echo "<tr class='table-info fw-bold'>
                  <td colspan='3' class='text-end'>Grand Total:</td>
                  <td>₹" . number_format($grand_total, 2) . "</td>
                  <td colspan='2'></td>
                </tr>";
      } else {
          echo "<tr><td colspan='6' class='text-center'>No payment records found</td></tr>";
      }
      ?>
    </tbody>
  </table>

  <a href="admin_dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>
</body>
</html>
