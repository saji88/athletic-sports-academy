<?php
include("config.php");

// Fetch athlete if chest number is entered
$athlete = null;
if(isset($_POST['chest_number'])) {
    $chest = intval($_POST['chest_number']);
    $athlete = $conn->query("SELECT * FROM athletes_detail WHERE chest_number=$chest")->fetch_assoc();
}

// Save results
if(isset($_POST['save_results'])) {
    $chest = intval($_POST['chest_number']);
    $event_scores = $_POST['score'] ?? [];
    $event_types = $_POST['event_type'] ?? [];

    foreach($event_scores as $event => $score) {
        $type = $event_types[$event];
        $athlete_info = $conn->query("SELECT * FROM athletes_detail WHERE chest_number=$chest")->fetch_assoc();
        $name = $athlete_info['name'];
        $school = $athlete_info['school_name'];
        // Avoid duplicate entries
        $conn->query("DELETE FROM results WHERE chest_number=$chest AND events='$event'");
        $conn->query("INSERT INTO results (chest_number, name, school_name, events, event_type, score)
                      VALUES ($chest, '$name', '$school', '$event', '$type', '$score')");
    }
    $success = "✅ Results saved successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🏃‍♂️ Add Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f4f6f9;
    font-family: 'Poppins', sans-serif;
}
.container {
    max-width: 900px;
    margin: 50px auto;
}
.card {
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    background: #fff;
    padding: 30px;
}
h2 {
    font-weight: 600;
    margin-bottom: 20px;
    color: #007bff;
}
.table th {
    background-color: #007bff;
    color: #fff;
}
.table td, .table th {
    vertical-align: middle;
    text-align: center;
}
.btn-success {
    background-color: #28a745;
    border: none;
    padding: 10px 139px;
    margin-left: 430px;
}
.btn-success:hover {
    background-color: #218838;
}
.btn-secondary {
    background-color: #6c757d;
    color: #fff;
    border-radius: 50px;
    padding: 10px 20px;
}
.btn-secondary:hover {
    background-color: #5a6268;
    text-decoration: none;
    color: #fff;
}
.alert-success {
    border-radius: 12px;
    font-weight: 500;
}
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2 class="text-center">🏃‍♂️ Add Results</h2>

        <?php if(isset($success)) echo "<div class='alert alert-success text-center'>$success</div>"; ?>

        <!-- Fetch Athlete Form -->
        <form method="POST" class="mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-8">
                    <label class="form-label">Enter Chest Number</label>
                    <input type="number" name="chest_number" class="form-control" required value="<?= $_POST['chest_number'] ?? '' ?>">
                </div>
                <div class="col-md-4 mt-4">
                    <button type="submit" class="btn btn-primary w-100 mt-2">Fetch Athlete</button>
                </div>
            </div>
        </form>

        <?php if($athlete): ?>
            <div class="mb-3 text-center">
                <h5>Athlete: <strong><?= htmlspecialchars($athlete['name']) ?></strong> | School: <strong><?= htmlspecialchars($athlete['school_name']) ?></strong></h5>
            </div>

            <!-- Results Form -->
            <form method="POST">
                <input type="hidden" name="chest_number" value="<?= $athlete['chest_number'] ?>">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Event Type</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $events = explode(",", $athlete['events']);
                        foreach($events as $event):
                            $event_type = strpos(strtolower($event),'run')!==false ? 'time' : 'distance';
                        ?>
                            <tr>
                                <td><input type="checkbox" checked disabled> <?= htmlspecialchars($event) ?></td>
                                <td>
                                    <input type="hidden" name="event_type[<?= $event ?>]" value="<?= $event_type ?>">
                                    <?= ucfirst($event_type) ?>
                                </td>
                                <td>
                                    <input type="number" step="0.01" name="score[<?= $event ?>]" class="form-control" placeholder="Enter score" required>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between mt-3">
                                        <button type="submit" name="save_results" class="btn btn-success">Save Results</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
    <a href="admin_dashboard.php" class="btn btn-secondary mt-3">⬅ Back to Dashboard</a>
</div>

</body>
</html>
