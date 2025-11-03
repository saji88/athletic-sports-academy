<?php
include("config.php");

// Fetch all training participants
$result = $conn->query("SELECT * FROM training ORDER BY id DESC");

// Summary data
$paid_total = $conn->query("SELECT SUM(amount) AS total FROM training WHERE payment_status='Paid'")->fetch_assoc()['total'] ?? 0;
$pending_total = $conn->query("SELECT SUM(amount) AS total FROM training WHERE payment_status='Pending'")->fetch_assoc()['total'] ?? 0;
$total_members = $conn->query("SELECT COUNT(*) AS cnt FROM training")->fetch_assoc()['cnt'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Training Summary</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            min-height: 100vh;
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #0d6efd;
        }
        .summary-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        .card-summary {
            width: 250px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
        }
        .card-summary h5 {
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
        }
        .card-summary p {
            font-size: 22px;
            font-weight: bold;
            color: #0d6efd;
            margin: 0;
        }
        table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        th {
            background-color: #0d6efd;
            color: white;
            text-align: center;
        }
        td, th {
            padding: 10px;
            text-align: center;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        img {
            border-radius: 50%;
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
        .btn-back {
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
        }
        .btn-back:hover {
            background-color: #084298;
        }
    </style>
</head>
<body>

<h2>🏋️ Training Participants Summary</h2>

<!-- Summary Cards -->
<div class="summary-cards">
    <div class="card-summary">
        <h5>Total Participants</h5>
        <p><?php echo $total_members; ?></p>
    </div>
    <div class="card-summary">
        <h5>Total Paid</h5>
        <p>₹<?php echo number_format($paid_total, 2); ?></p>
    </div>
    <div class="card-summary">
        <h5>Total Pending</h5>
        <p>₹<?php echo number_format($pending_total, 2); ?></p>
    </div>
</div>

<!-- Participants Table -->
<div class="table-responsive">
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Photo</th>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>School</th>
            <th>Amount (₹)</th>
            <th>Status</th>
            <th>Payment Date</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><img src="<?php echo $row['photo']; ?>" alt="photo"></td>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo $row['age']; ?></td>
            <td><?php echo htmlspecialchars($row['school_name']); ?></td>
            <td><?php echo number_format($row['amount'], 2); ?></td>
            <td>
                <span class="badge <?php echo ($row['payment_status']=='Paid' ? 'bg-success' : 'bg-danger'); ?>">
                    <?php echo $row['payment_status']; ?>
                </span>
            </td>
            <td><?php echo $row['payment_date']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

<!-- Back Button -->
<div class="text-center mt-4">
    <button class="btn btn-back" onclick="window.location.href='training.php';">Back to Registration</button>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
