<?php
include("config.php");

$id = $_GET['id'] ?? null;
if(!$id){
    echo "<p style='text-align:center;color:red;'>No athlete selected.</p>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM training WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$athlete = $result->fetch_assoc();

if(!$athlete){
    echo "<p style='text-align:center;color:red;'>Athlete not found.</p>";
    exit;
}

// --- Clean payment status ---
$payment_status_raw = $athlete['payment_status'] ?? '';
$payment_status_clean = strtolower(trim($payment_status_raw));

if(strpos($payment_status_clean, 'paid') !== false){
    $badge_class = 'badge-paid';
    $display_status = 'Paid';
}else{
    $badge_class = 'badge-pending';
    $display_status = 'Pending';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Athlete Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background: #f0f8ff; padding: 40px; }
.card { max-width: 600px; margin: auto; background: white; border-radius: 20px; padding: 30px 40px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); text-align:center; }
.card img { border-radius:50%; width:120px; height:120px; object-fit:cover; margin-bottom:20px; }
h2 { color:#0d6efd; margin-bottom:20px; }
.table td { padding:10px; text-align:left; }
.badge-paid{background:#28a745; color:white; padding:5px 10px; border-radius:5px;}
.badge-pending{background:#dc3545; color:white; padding:5px 10px; border-radius:5px;}
.btn-back{margin-top:20px; background:#0d6efd; color:white; border:none; border-radius:8px; padding:10px 20px; font-weight:600; margin-right:10px;}
.btn-back:hover{background:#084298;}
.btn-exit{margin-top:20px; background:#dc3545; color:white; border:none; border-radius:8px; padding:10px 20px; font-weight:600;}
.btn-exit:hover{background:#b02a37;}
</style>
</head>
<body>

<div class="card">
<h2>✅ Athlete Registered</h2>

<img src="<?php echo htmlspecialchars($athlete['photo']); ?>" alt="Photo">

<table class="table table-borderless">
<tr><td><strong>ID:</strong></td><td><?php echo $athlete['id']; ?></td></tr>
<tr><td><strong>Name:</strong></td><td><?php echo htmlspecialchars($athlete['name']); ?></td></tr>
<tr><td><strong>Age:</strong></td><td><?php echo $athlete['age']; ?></td></tr>
<tr><td><strong>School:</strong></td><td><?php echo htmlspecialchars($athlete['school_name']); ?></td></tr>
<tr><td><strong>Amount (₹):</strong></td><td><?php echo number_format($athlete['amount'],2); ?></td></tr>
<tr><td><strong>Payment Status:</strong></td>
<td><span class="<?php echo $badge_class; ?>"><?php echo $display_status; ?></span></td></tr>
<tr><td><strong>Payment Date:</strong></td><td><?php echo $athlete['payment_date'] ?: '-'; ?></td></tr>
</table>

<div>
    <button class="btn btn-back" onclick="window.location.href='training.php';">Back to Registration</button>
    <button class="btn btn-exit" onclick="window.location.href='index.php';">Exit</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
