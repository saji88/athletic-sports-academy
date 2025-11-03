<?php
include("config.php");

if(isset($_POST['submit'])){
    $name           = trim($_POST['name']);
    $dob            = $_POST['date_of_birth'];
    $school_name    = trim($_POST['school_name']);
    $amount         = 500; // default monthly payment
    $payment_status = $_POST['payment_status'];
    $payment_date   = $_POST['payment_date'];

    // Auto age calculation in PHP
    $birthDate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;

    // Photo upload
    $photo_path = "";
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
        $target_dir = "uploads/training_photos/";
        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }
        $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $photo_name;
        if(move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)){
            $photo_path = $target_file;
        }
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO training (name, date_of_birth, age, school_name, photo, amount, payment_status, payment_date)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissdss", $name, $dob, $age, $school_name, $photo_path, $amount, $payment_status, $payment_date);

    if($stmt->execute()){
        $new_id = $stmt->insert_id;
        header("Location: training_summary.php?id=$new_id");
        exit;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Training Registration</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f0f8ff; padding: 40px; }
.card { max-width: 600px; margin: auto; border-radius: 20px; padding: 30px 40px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); background: white; }
h2 { text-align: center; margin-bottom: 25px; color: #0d6efd; }
.btn-submit { background-color: #0d6efd;
     color: white;
      border-radius: 8px;
      padding: 10px 40px;
       font-weight: 600; }
.btn-submit:hover { 
    background-color: #084298; 
}
.btn-exit {
     background-color: #032e4c; 
     color: white; border-radius: 8px;
      padding: 10px 40px;
       font-weight: 600;
     }
.btn-exit:hover {
     background-color:  #032e4c;
     color:white
      }
</style>
<script>
function calculateAge() {
    const dob = document.getElementById("dob").value;
    if(dob){
        const birthDate = new Date(dob);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if(m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
        document.getElementById("age").value = age;
    }
}
</script>
</head>
<body>

<div class="card">
<h2>🏋️ Training Registration</h2>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" id="dob" class="form-control" onchange="calculateAge()" required>
    </div>

    <div class="mb-3">
        <label>Age</label>
        <input type="text" name="age" id="age" class="form-control" readonly placeholder="Auto-calculated">
    </div>

    <div class="mb-3">
        <label>School Name</label>
        <input type="text" name="school_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*" required>
    </div>

    <div class="mb-3">
        <label>Monthly Amount (₹)</label>
        <input type="number" name="amount" value="500" class="form-control" readonly>
    </div>

    <div class="mb-3">
        <label>Payment Status</label>
        <select name="payment_status" class="form-select" required>
            <option value="">Select</option>
            <option value="Paid">Paid</option>
            <option value="Pending">Pending</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Payment Date</label>
        <input type="date" name="payment_date" class="form-control" required>
    </div>

    <div class="d-flex justify-content-center mt-4">
        <button type="submit" name="submit" class="btn btn-submit me-3">Register</button>
        <a href="index.php" class="btn btn-exit">Exit</a>
    </div>
</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
