<?php
session_start();
include("config.php");

if(isset($_POST['submit'])){
 

    // Collect data
    $school_name = mysqli_real_escape_string($conn, $_POST['school_name']);
    $phone       = mysqli_real_escape_string($conn, $_POST['phone']);
    $name        = mysqli_real_escape_string($conn, $_POST['athlete_name']);
    $dob         = $_POST['dob'];
    $gender      = $_POST['gender'];

    // Calculate age
    $birthdate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($birthdate)->y;

    // Events
    $events = $_POST['events'] ?? [];
    $event_list = implode(", ", $events);
    $amount = count($events) * 100;

    // Upload photo
    $photo = $_FILES['photo'];
    $photo_name = time() . "_" . basename($photo['name']);
    $photo_path = "uploads/" . $photo_name;
    move_uploaded_file($photo['tmp_name'], $photo_path);

    // Insert into DB
    $insert = "INSERT INTO athletes_detail 
        (school_name, phonenum, name, date_of_birth, age, gender, events, photo, amount, payment_status, created_at)
        VALUES ('$school_name', '$phone', '$name', '$dob', '$age', '$gender', '$event_list', '$photo_path', '$amount', 'paid', NOW())";
    mysqli_query($conn, $insert);

    // Store data in session for payment page
    $_SESSION['athlete_id']   = mysqli_insert_id($conn);
    $_SESSION['athlete_name'] = $name;
    $_SESSION['school_name']  = $school_name;
    $_SESSION['events']       = $event_list;
    $_SESSION['amount']       = $amount;

    // Redirect to payment page
    header("Location: payment.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Athlete Registration</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(to right, #f8f9fa, #e9ecef); font-family: 'poppins', sans-serif; }
.container { max-width: 700px; margin: 60px auto; background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
h2 { text-align: center; margin-bottom: 25px; font-weight: 700; }
a.btn.exit { 
      border: 2px solid #032e4c;
    background-color: #032e4c;
    padding: 6px 50px;
    color: wheat;
    margin-left: 8px;
        margin-top: 21px;
}
.exit button.btn.btn-primary {
    margin-top: 22px;
}
.exit {
    text-align: center;
 }
</style>
</head>
<body>
<div class="container">
  <h2>Athlete Registration</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>School Name</label>
      <select name="school_name" class="form-control" required>
        <option value="">Select School</option>
        <option>Greenwood High</option>
        <option>Sunrise Public School</option>
        <option>St. Mary’s School</option>
        <option>Hilltop Academy</option>
        <option>Riverdale School</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Phone Number</label>
      <input type="text" name="phone" class="form-control" required pattern="\d{10}" title="Enter 10-digit number">
    </div>

    <div class="mb-3">
      <label>Athlete Name</label>
      <input type="text" name="athlete_name" class="form-control" required>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Date of Birth</label>
        <input type="date" name="dob" id="dob" class="form-control" required onchange="calculateAge()">
      </div>
      <div class="col-md-6 mb-3">
        <label>Age</label>
        <input type="text" id="age" class="form-control" readonly>
      </div>
    </div>

    <div class="mb-3">
      <label>Gender</label>
      <select name="gender" class="form-control" required>
        <option value="">Select</option>
        <option>Male</option>
        <option>Female</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Events (₹100 per event)</label>
      <div class="row g-2">
        <div class="col-md-4"><input type="checkbox" name="events[]" value="100m Sprint"> 100m Sprint</div>
        <div class="col-md-4"><input type="checkbox" name="events[]" value="Relay Race"> Relay Race</div>
        <div class="col-md-4"><input type="checkbox" name="events[]" value="High Jump"> High Jump</div>
        <div class="col-md-4"><input type="checkbox" name="events[]" value="Shot Put"> Shot Put</div>
        <div class="col-md-4"><input type="checkbox" name="events[]" value="Hurdles"> Hurdles</div>
        <div class="col-md-4"><input type="checkbox" name="events[]" value="Javelin Throw"> Javelin Throw</div>
        <div class="col-md-4"><input type="checkbox" name="events[]" value="Discus throw"> Discus throw</div>
        <div class="col-md-4"><input type="checkbox" name="events[]" value="Hammer throw"> Hammer throw</div>
        <div class="col-md-4"><input type="checkbox" name="events[]" value=" Long Jump"> Long Jump</div>
      </div>
    </div>

    <div class="mb-3">
      <label>Upload Photo</label>
      <input type="file" name="photo" class="form-control" required>
    </div>

    
  <div class="exit">
    <button type="submit" name="submit" class="btn btn-primary ">Register & Proceed to Payment</button>
    <a href="index.php" class="btn exit">Exit</a>
  </div>
  </form>
</div>

<script>
function calculateAge() {
  const dob = new Date(document.getElementById('dob').value);
  if (!dob) return;
  const today = new Date();
  let age = today.getFullYear() - dob.getFullYear();
  const m = today.getMonth() - dob.getMonth();
  if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
  document.getElementById('age').value = age;
}
</script>
</body>
</html>
