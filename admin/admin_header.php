<?php
session_start();
include 'config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { overflow-x: hidden; }
        .sidebar { height: 100vh; position: fixed; }
        .sidebar a { display: block; padding: 10px; color: white; text-decoration: none; }
        .sidebar a:hover { background-color: #495057; text-decoration: none; }
        .content { margin-left: 200px; padding: 20px; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark sidebar p-3" style="width:200px;">
        <h4 class="text-white mb-4">Admin Panel</h4>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_events.php">Events</a>
        <a href="admin_athletes.php">Athletes</a>
        <a href="admin_results.php">Results</a>
        <a href="admin_winners.php">Winners</a>
        <a href="admin_schools.php">Schools</a>
        <a href="admin_schedules.php">Schedules</a>
        <a href="admin_payment.php">Payments</a>
        <hr class="text-white">
        <a href="admin_logout.php" class="text-danger">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content flex-fill">
