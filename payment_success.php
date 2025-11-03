<?php
session_start();
include("config.php");

if(!isset($_SESSION['athlete_id'])){
    header("Location: athletes_register.php");
    exit;
}

// --- Generate Sequential Chest Number starting from 1001 ---
if (!function_exists('generateUniqueChestNumber')) {
    function generateUniqueChestNumber($conn) {
        // Get current maximum chest_number
        $result = $conn->query("SELECT MAX(chest_number) AS max_chest FROM athletes_detail");
        $row = $result->fetch_assoc();
        $max_chest = intval($row['max_chest']);
        
        if($max_chest < 1000){ // No chest numbers yet
            return 1001;
        } else {
            return $max_chest + 1; // Increment sequentially
        }
    }
}

// Athlete ID from session
$athlete_id = $_SESSION['athlete_id'] ?? null;

if($athlete_id){
    // Check if chest_number already exists
    $athlete_data = $conn->query("SELECT chest_number FROM athletes_detail WHERE id = $athlete_id")->fetch_assoc();
    if(empty($athlete_data['chest_number'])){
        $chest_number = generateUniqueChestNumber($conn);
        $conn->query("UPDATE athletes_detail SET chest_number = $chest_number WHERE id = $athlete_id");
    }
}

// Fetch full athlete details
$query = "SELECT * FROM athletes_detail WHERE id='$athlete_id' LIMIT 1";
$result = mysqli_query($conn, $query);
$athlete = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Success</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f2f2f2; font-family:sans-serif; }
.container { max-width:600px; margin:80px auto; background:white; padding:40px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.1); text-align:center; }
h2 { color:#28a745; }
.table { margin-top:20px; }
a.btn.exit {
    border: 2px solid #032e4c;
    background-color: #032e4c;
    padding: 5px 50px;
    margin-top: 16px;
    color: white;
}
a.btn.exit:active { background-color:wheat; }
</style>
</head>
<body>
<div class="container">
    <h2>✅ Payment Successful!</h2>
    <table class="table table-bordered mt-3">
        <tr><th>Chest Number</th><td><?= $athlete['chest_number'] ?></td></tr>
        <tr><th>Name</th><td><?= htmlspecialchars($athlete['name']) ?></td></tr>
        <tr><th>School</th><td><?= htmlspecialchars($athlete['school_name']) ?></td></tr>
        <tr><th>Events</th><td><?= htmlspecialchars($athlete['events']) ?></td></tr>
        <tr><th>Amount</th><td>₹<?= $athlete['amount'] ?>.00</td></tr>
        <tr><th>Payment Method</th><td><?= strtoupper($athlete['payment_ref']) ?></td></tr>
        <tr><th>Status</th><td><span class="badge bg-success">Paid</span></td></tr>
    </table>
    <a href="athletes_register.php" class="btn btn-outline-secondary mt-3">Register Next Athlete</a>
    <a href="index.php" class="btn exit">Exit</a>
</div>
</body>
</html>
