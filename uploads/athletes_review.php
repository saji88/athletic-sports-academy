<?php
session_start();
include("config.php");

$query = "SELECT * FROM athletes_detail ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Athletes Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.container { margin-top:50px; }
</style>
</head>
<body>
<div class="container">
    <h2>Athletes Dashboard</h2>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>School</th>
                <th>Events</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($athlete = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($athlete['name']) ?></td>
                <td><?= htmlspecialchars($athlete['school_name']) ?></td>
                <td><?= htmlspecialchars($athlete['events']) ?></td>
                <td>₹<?= $athlete['amount'] ?>.00</td>
                <td>
                    <?= strtolower($athlete['payment_status'])=='paid' ? 
                        '<span class="badge bg-success">Paid</span>' : 
                        '<span class="badge bg-warning text-dark">Pending</span>' ?>
                </td>
                <td>
                    <?php if(strtolower($athlete['payment_status'])!='paid'): ?>
                        <form method="POST" action="payment.php">
                            <input type="hidden" name="athlete_id" value="<?= $athlete['id'] ?>">
                            <input type="hidden" name="athlete_name" value="<?= htmlspecialchars($athlete['name']) ?>">
                            <input type="hidden" name="school_name" value="<?= htmlspecialchars($athlete['school_name']) ?>">
                            <input type="hidden" name="events" value="<?= htmlspecialchars($athlete['events']) ?>">
                            <input type="hidden" name="amount" value="<?= $athlete['amount'] ?>">
                            <button type="submit" class="btn btn-success btn-sm">Pay</button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-sm" disabled>Paid</button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
