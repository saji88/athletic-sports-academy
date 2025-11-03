<?php
include('config.php');

// Fetch athletes aged 13–14
$under14_athletes = [];
$res = $conn->query("SELECT * FROM athletes_detail WHERE age >= 13 AND age <= 14 ORDER BY name ASC");
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $under14_athletes[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Under 14 Athletes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fc; font-family: 'Poppins', sans-serif; }
table th, table td { vertical-align: middle !important; }
</style>
</head>
<body class="p-3">
<div class="container">
    <h3 class="mb-4 text-center">🏃‍♂️🏃‍♀️ Athletes Under 14</h3>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>School</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Events</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($under14_athletes)) {
                $sn = 1;
                foreach ($under14_athletes as $athlete) {
                    echo "<tr>
                            <td>{$sn}</td>
                            <td>{$athlete['name']}</td>
                            <td>{$athlete['school_name']}</td>
                            <td>{$athlete['age']}</td>
                            <td>{$athlete['gender']}</td>
                            <td>{$athlete['events']}</td>
                          </tr>";
                    $sn++;
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No athletes under 14 found</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="text-center mt-3">
        <a href="admin_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
