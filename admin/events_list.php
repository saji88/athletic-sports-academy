<?php
include("config.php");

// Check database connection
if (!$conn) {
    die("<p style='color:red;'>Connection failed: " . mysqli_connect_error() . "</p>");
}

// Fetch all athletes
$sql = "SELECT * FROM athletes_detail ORDER BY id ASC";
$res = $conn->query($sql);

$athletes = [];
$debug_msgs = [];

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        // Split events by comma for badges
        $events_list = !empty($row['events']) ? explode(',', $row['events']) : [];
        $athletes[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'school_name' => $row['school_name'],
            'age' => $row['age'],
            'gender' => $row['gender'],
            'events' => $events_list
        ];
    }
} else {
    $debug_msgs[] = "<span style='color:orange;'>No athletes found in athletes_detail table</span>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Athletes & Events</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">
<div class="container">
    <h3 class="text-center mb-4">🏅 Athletes & Their Events</h3>

    <!-- Debug Messages -->
    <?php if(!empty($debug_msgs)): ?>
        <div class="mb-3">
            <h5>Debug Info:</h5>
            <?php foreach($debug_msgs as $msg) echo "<p>$msg</p>"; ?>
        </div>
    <?php endif; ?>

    <!-- Athletes Table -->
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>School</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Events</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($athletes)): ?>
                <?php foreach($athletes as $ath): ?>
                    <tr>
                        <td><?= htmlspecialchars($ath['id']) ?></td>
                        <td><?= htmlspecialchars($ath['name']) ?></td>
                        <td><?= htmlspecialchars($ath['school_name']) ?></td>
                        <td><?= htmlspecialchars($ath['age']) ?></td>
                        <td><?= htmlspecialchars($ath['gender']) ?></td>
                        <td>
                            <?php if(!empty($ath['events'])): ?>
                                <?php foreach($ath['events'] as $event): ?>
                                    <span class="badge bg-primary me-1"><?= htmlspecialchars(trim($event)) ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-muted">No events</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No athletes found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="admin_dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>
</body>
</html>
