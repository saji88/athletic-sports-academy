<?php
session_start();

// Check if session exists before destroying
if (isset($_SESSION['username']) || session_id() != '') {
    session_unset();      // Remove all session variables
    session_destroy();    // Destroy the session
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .logout-box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
        }
        h2 {
            color: #198754;
            margin-bottom: 10px;
        }
        p {
            color: #555;
        }
        .btn-custom {
            background-color: #198754;
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            border: none;
        }
        .btn-custom:hover {
            background-color: #157347;
        }
    </style>
</head>
<body>

    <div class="logout-box">
        <h2>Successfully Logged Out </h2>
        <a href="admin_login.php" class="btn btn-custom mt-3">Go to Login</a>
    </div>

</body>
</html>
