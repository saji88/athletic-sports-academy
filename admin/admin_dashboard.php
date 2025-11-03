<?php
include('config.php');

// --- Dashboard Stats ---
$total_athletes = $conn->query("SELECT COUNT(*) AS total FROM athletes_detail")->fetch_assoc()['total'] ?? 0;
$total_school = $conn->query("SELECT COUNT(DISTINCT school_name) AS total FROM athletes_detail")->fetch_assoc()['total'] ?? 0;

// --- Training Stats ---
$total_training = $conn->query("SELECT COUNT(*) AS total FROM training")->fetch_assoc()['total'] ?? 0;
$total_training_payments = $conn->query("SELECT SUM(amount) AS total FROM training WHERE payment_status='Paid'")->fetch_assoc()['total'] ?? 0;

// --- Event Stats ---
$total_events = $conn->query("SELECT COUNT(*) AS total FROM athletes_detail WHERE events IS NOT NULL AND events != ''")->fetch_assoc()['total'] ?? 0;

// --- Age Category Counts ---
$under10 = $under12 = $under14 = $under16 = 0;
$res = $conn->query("SELECT age FROM athletes_detail");
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $age = intval($row['age']);
        if ($age >= 0 && $age <= 10) $under10++;
        else if ($age >= 11 && $age <= 12) $under12++;
        else if ($age >= 13 && $age <= 14) $under14++;
        else if ($age >= 15 && $age <= 16) $under16++;
    }
}

// --- Payments & Tickets ---
$total_payments = $conn->query("SELECT SUM(amount) AS total FROM athletes_detail WHERE payment_status='Paid'")->fetch_assoc()['total'] ?? 0;
$pending_payments = $conn->query("SELECT COUNT(*) AS total FROM athletes_detail WHERE payment_status='Pending'")->fetch_assoc()['total'] ?? 0;
$total_tickets = $conn->query("SELECT COUNT(*) AS total FROM tickets")->fetch_assoc()['total'] ?? 0;
// Total Payments Collected from training athletes
$result_training_payments = $conn->query("SELECT SUM(amount) AS total_payment FROM training");
$row_training = $result_training_payments->fetch_assoc();
$total_training_payments = floatval($row_training['total_payment'] ?? 0);

// Entry Tickets
$total_entry_tickets = $conn->query("SELECT COUNT(*) AS total FROM tickets")->fetch_assoc()['total'] ?? 0;
$total_entry_payments = $conn->query("SELECT SUM(total_amount) AS total FROM tickets")->fetch_assoc()['total'] ?? 0;


// --- Grand Total ---
$event_total = $conn->query("SELECT SUM(amount) AS total FROM athletes_detail")->fetch_assoc()['total'] ?? 0;
$training_total = $conn->query("SELECT SUM(amount) AS total FROM training")->fetch_assoc()['total'] ?? 0;
$ticket_total = $conn->query("SELECT SUM(total_amount) AS total FROM tickets")->fetch_assoc()['total'] ?? 0;

$grand_total = $event_total + $training_total + $ticket_total;

?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🏆 Admin Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fc;
    margin: 0;
    padding: 0;
}
header {
    background-color: #007bff;
    color: #fff;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header a { color: #fff; text-decoration: none; font-size: 0.9rem; background: #333; padding: 0.3rem 0.8rem; border-radius: 5px; }
header a:hover { background: #555; }
.container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
.dashboard { display: flex; flex-wrap: wrap; gap: 1.5rem; }
a.card-link {
    text-decoration: none;
    flex: 1 1 220px;
}
.card {
    display: block;
    background: #fff;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.2s, background 0.2s;
    color: inherit;
}
.card:hover {
    transform: translateY(-5px);
    background: #e9f5ff;
}
.card h5 { margin: 0.5rem 0; font-size: 1.1rem; color: #555; }
.card h2 { margin: 0; font-size: 2rem; font-weight: bold; color: #212529; }
.category-card { border-left: 5px solid; }
.category-card:nth-child(1) { border-color: #007bff; }
.category-card:nth-child(2) { border-color: #28a745; }
.category-card:nth-child(3) { border-color: #ffc107; }
.category-card:nth-child(4) { border-color: #dc3545; }
h4 { margin-bottom: 1rem; color: #333; }
@media (max-width: 768px) { .dashboard { flex-direction: column; align-items: center; } }
</style>
</head>
<body>

<header>
    <h2>Admin Dashboard</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">

<!-- Main Stats -->
<h4>🎯 Event Athletes</h4>
<div class="dashboard">
    <a href="athletes_list.php" class="card-link">
        <div class="card category-card">
            <h5>Total Athletes</h5>
            <h2><?= $total_athletes ?></h2>
        </div>
    </a>
    <a href="school_list.php" class="card-link">
        <div class="card category-card">
            <h5>Total Schools</h5>
            <h2><?= $total_school ?></h2>
        </div>
    </a>
    <a href="events_list.php" class="card-link">
        <div class="card category-card">
            <h5>Total Events</h5>
            <h2><?= $total_events ?></h2>
        </div>
    </a>
    <a href="payments_list.php" class="card-link">
        <div class="card category-card">
            <h5>Payments Collected</h5>
            <h2>₹<?= number_format($total_payments,2) ?></h2>
        </div>
    </a>
</div>

<!-- Event Category Breakdown -->
<h4 class="mt-5">🎯 Event Schedules by Category</h4>
<div class="dashboard">
    <a href="event_under10.php" class="card-link">
        <div class="card category-card">
            <h5>Under 10</h5>
            <h2><?= $under10 ?></h2>
        </div>
    </a>
    <a href="event_under12.php" class="card-link">
        <div class="card category-card">
            <h5>Under 12</h5>
            <h2><?= $under12 ?></h2>
        </div>
    </a>
    <a href="event_under14.php" class="card-link">
        <div class="card category-card">
            <h5>Under 14</h5>
            <h2><?= $under14 ?></h2>
        </div>
    </a>
    <a href="event_under16.php" class="card-link">
        <div class="card category-card">
            <h5>Under 16</h5>
            <h2><?= $under16 ?></h2>
        </div>
    </a>
</div>

<!-- Training And Payments-->
<h4 class="mt-5">🎯 Training And Payments</h4>
<div class="dashboard">
    <a href="training_list.php" class="card-link">
        <div class="card category-card">
            <h5>Training Athletes</h5>
            <h2><?= $total_training ?></h2>
        </div>
    </a>
    <a href="training_payments.php" class="card-link">
        <div class="card category-card">
            <h5>Training Payments</h5>
            <h2>₹<?= number_format($total_training_payments,2) ?></h2>
        </div>
    </a>
    <!-- 💰 Grand Payment Summary -->
<a href="grand_total_summary.php" class="card-link">
    <div class="card category-card text-center">
        <h5> Grand Total</h5>
        <h2>₹<?= number_format($grand_total, 2) ?></h2>
    </div>
</a>
</div>
<h4 class="mt-5">🎯 results management</h4>
<div class="dashboard">
<a href="add_results.php" class="card-link">
    <div class="card category-card">
        <h5>Add Scores</h5>
    </div>
</a>


<a href="results_dashboard.php" class="card-link">
    <div class="card category-card">
        <h5>Generate certificates</h5>
    </div>
</a>


<a href="results_list.php" class="card-link">
  <div class="card category-card">
    <h5> Overall Results</h5>
  </div>
</a>
</div>

<h4 class="mt-5">🎯 Event result gallery</h4>
<div class="dashboard">
<a href="add_result.php" class="card-link">
    <div class="card category-card">
        <h5>display results</h5>
    </div>
</a>

<a href="upload.php" class="card-link">
    <div class="card category-card">
        <h5>upload images and videos</h5>
    </div>
</a>
</div>
</div>
</body>
</html>
