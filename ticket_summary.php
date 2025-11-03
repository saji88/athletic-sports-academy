<?php
include("config.php");

if (!isset($_GET['id'])) {
  echo "<h3>No booking found.</h3>";
  exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tickets WHERE id=$id");
$ticket = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🎫 Ticket Summary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    a.btn.btn-outline-primary {
    margin-right: 6px;
}
  .exit a.btn {
    border: 2px solid;
    border-radius: 5px;
    background-color: #032e4c;
    padding: 6px;
    display: flex;
    width: 100px;
    flex-direction: column;
    color: white;
    flex-wrap: nowrap;
    align-content: stretch;
    justify-content: space-evenly;
    align-items: center;
    margin-left: 4px;
}
.text-center.mt-3 {
    display: flex;
    margin: auto;
}
</style>
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 600px; border-radius: 20px;">
      <h3 class="text-center mb-4 text-success">✅ Booking Confirmed!</h3>
      <table class="table table-bordered">
        <tr><th>Name</th><td><?= $ticket['name'] ?></td></tr>
        <tr><th>Email</th><td><?= $ticket['email'] ?></td></tr>
        <tr><th>Event</th><td><?= $ticket['event_name'] ?></td></tr>
        <tr><th>Tickets</th><td><?= $ticket['ticket_count'] ?></td></tr>
        <tr><th>Price per Ticket</th><td>₹<?= $ticket['ticket_price'] ?></td></tr>
        <tr><th>Total</th><td><strong>₹<?= $ticket['total_amount'] ?></strong></td></tr>
        <tr><th>Booking Date</th><td><?= $ticket['booking_date'] ?></td></tr>
      </table>
      <div class="text-center mt-3">
        <a href="ticket_booking.php" class="btn btn-outline-primary">Book Another</a>
        <div class="exit">
       <a href="index.php" class="btn ">exit</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
