<?php
session_start();
include("config.php");

// Ensure session has athlete info
if(!isset($_SESSION['athlete_id'])){
    header("Location: athletes_register.php");
    exit;
}

// Fetch session variables
$athlete_name = $_SESSION['athlete_name'];
$school_name  = $_SESSION['school_name'];
$event_list   = $_SESSION['events'];
$amount       = $_SESSION['amount'];
$athlete_id   = $_SESSION['athlete_id'];

// ✅ Format amount properly (show ₹200.00, not ₹200.00.00)
$amount = (float)$amount;                           // make sure it’s numeric
$formatted_amount = number_format($amount, 2);      // force two decimal places

// Handle payment confirmation
if(isset($_POST['pay'])){
    $payment_method = $_POST['payment_method'] ?? 'upi';

    // Update DB
    $query = "UPDATE athletes_detail 
              SET payment_status='Paid', payment_ref='$payment_method'
              WHERE id='$athlete_id'";
    mysqli_query($conn, $query);

    // Redirect to success page
    header("Location: payment_success.php");
    exit;
}

// Generate demo UPI QR
$upi_id = "demo@upi";
$qr_text = "upi://pay?pa=$upi_id&pn=".urlencode($athlete_name)."&am=$formatted_amount&cu=INR";
$imageString = '';
if(file_exists('phpqrcode/qrlib.php')){
    include('phpqrcode/qrlib.php');
    ob_start();
    QRcode::png($qr_text, null, 'L', 6, 2);
    $imageString = base64_encode(ob_get_contents());
    ob_end_clean();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pay for <?= htmlspecialchars($athlete_name) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:sans-serif; background:#f2f2f2; }
.container { max-width:500px; margin:60px auto; background:white; padding:30px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1); text-align:center;}
.hidden { display:none; }
</style>
</head>
<body>
<div class="container">
    <h2>Pay for <?= htmlspecialchars($athlete_name) ?></h2>
    <p><b>School:</b> <?= htmlspecialchars($school_name) ?></p>
    <p><b>Events:</b> <?= htmlspecialchars($event_list) ?></p>
    <p><b>Total Amount:</b> ₹<?= $formatted_amount ?></p>

    <form method="POST">
        <label>Select Payment Method:</label>
        <select name="payment_method" class="form-control mb-3" onchange="toggleSections(this.value)">
            <option value="upi">UPI / QR Code</option>
            <option value="netbanking">Internet Banking</option>
        </select>

        <!-- UPI Section -->
        <div id="upi-section">
            <?php if($imageString): ?>
                <p>Scan QR Code to Pay:</p>
                <img src="data:image/png;base64,<?= $imageString ?>" alt="UPI QR Code">
                <p>UPI ID: <b><?= $upi_id ?></b></p>
            <?php else: ?>
                <p>QR Code not available. Use Internet Banking instead.</p>
            <?php endif; ?>
        </div>

        <!-- Net Banking Section -->
        <div id="netbanking-section" class="hidden">
            <p>Use the following demo bank account:</p>
            <ul style="list-style:none; padding-left:0;">
                <li><b>Account Name:</b> Demo Sports Academy</li>
                <li><b>Account Number:</b> 1234567890</li>
                <li><b>IFSC:</b> DEMO0001234</li>
                <li><b>Bank:</b> Demo Bank</li>
            </ul>
        </div>

        <button type="submit" name="pay" class="btn btn-success w-100 mt-3">Confirm Payment</button>
    </form>
</div>

<script>
function toggleSections(method){
    document.getElementById('upi-section').style.display = method=='upi' ? 'block':'none';
    document.getElementById('netbanking-section').style.display = method=='netbanking' ? 'block':'none';
}
</script>
</body>
</html>
