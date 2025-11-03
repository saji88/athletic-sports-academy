<?php
include('config.php');

// Fetch all training records
$result = $conn->query("SELECT id, name, amount, payment_status, payment_date FROM training ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Training Payments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Training Payment Details</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['amount']}</td>
                        <td>{$row['payment_status']}</td>
                        <td>{$row['payment_date']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No payment records found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
