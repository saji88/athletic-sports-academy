<?php
include("config.php");

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $event_name = $_POST['event_name'];
    $ticket_count = (int)$_POST['ticket_count'];

    // 🎯 Fixed ticket price (user cannot change)
    $ticket_price = 100.00;

    // ✅ Calculate total amount
    $total_amount = $ticket_count * $ticket_price;

    // ✅ Insert booking data
    $sql = "INSERT INTO tickets (name, email, event_name, ticket_count, ticket_price, total_amount)
            VALUES ('$name', '$email', '$event_name', '$ticket_count', '$ticket_price', '$total_amount')";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        header("Location: ticket_summary.php?id=$last_id");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🎟️ Book Your Ticket</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
  function updateTotal() {
    let count = document.getElementById("ticket_count").value;
    let price = 100; // Fixed price
    document.getElementById("total").value = count * price;
  }
  </script>
</head>
<style>
 a.btn.exit {
    border: 2px solid #032e4c;
    background-color: #032e4c;
    padding: 8px 50px;
    margin-top: 1px;
     color: white;
    margin-left: 6px;
}
  </style>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 600px; border-radius: 20px;">
      <h3 class="text-center mb-4 text-primary">🎫 Ticket Booking</h3>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Event Name</label>
          <select name="event_name" class="form-select" required>
            <option value="">Select Event</option>
            <option>Opening Ceremony</option>
            <option>100m Race</option>
            <option>Long Jump</option>
            <option>Closing Ceremony</option>
          </select>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Tickets</label>
            <input type="number" id="ticket_count" name="ticket_count" class="form-control" value="1" min="1" onchange="updateTotal()" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Price per Ticket (₹)</label>
            <!-- 🔒 Fixed price, readonly -->
            <input type="number" id="ticket_price" class="form-control" value="100" readonly>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Total (₹)</label>
          <input type="text" id="total" class="form-control" readonly value="100">
        </div>
        <div class="text-center">
          
          <div class="exit">
            <button type="submit" name="submit" class="btn btn-primary px-4 py-2">Confirm Booking</button>
            <a href="index.php" class="btn exit">Exit</a></div>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
