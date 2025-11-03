<?php
session_start();
$athlete_name = $_SESSION['athlete_name'] ?? 'Unknown';
$school_name  = $_SESSION['school_name'] ?? 'Not Provided';
$events       = $_SESSION['events'] ?? [];
$amount       = $_SESSION['amount'] ?? 0;
$event_list   = is_array($events) ? implode(", ", $events) : $events;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Payment Summary</h2>
    <p><strong>School:</strong> <?= htmlspecialchars($school_name) ?></p>
    <p><strong>Athlete:</strong> <?= htmlspecialchars($athlete_name) ?></p>
    <p><strong>Events:</strong> <?= htmlspecialchars($event_list) ?></p>
    <p><strong>Total Amount:</strong> ₹<?= htmlspecialchars($amount) ?>.00</p>

    <form method="POST" action="payment.php">
        <input type="hidden" name="amount" value="<?= htmlspecialchars($amount) ?>">
        <button type="submit" class="btn btn-primary w-100">Proceed to Payment</button>
    </form>
</div>
</body>
</html>
