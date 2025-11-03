<?php
include("config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🏆 Results Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f6f9; font-family:'Poppins',sans-serif; }
.card { border-radius:12px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
a.btn.btn-secondary.mt-3 {
    margin: 30px 0px;
    padding: 5px 30px 5px 30px;
}
</style>
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4 text-center">🏅 Event Results Summary</h2>
  <a href="admin_dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

  <?php
  $events = $conn->query("SELECT DISTINCT events FROM results ORDER BY events ASC");
  if ($events->num_rows > 0) {
    while ($event = $events->fetch_assoc()) {
      $event_name = $event['events'];

      // Find event type (time or distance)
      $type_q = $conn->query("SELECT event_type FROM results WHERE events='$event_name' LIMIT 1");
      $event_type = $type_q->fetch_assoc()['event_type'];

      // Sort logic based on type
      $order = ($event_type === 'time') ? "ASC" : "DESC";
      $winners = $conn->query("SELECT * FROM results WHERE events='$event_name' ORDER BY score $order LIMIT 3");
  ?>
      <div class="card p-3">
        <h4 class="text-primary">🎯 <?= htmlspecialchars($event_name) ?> (<?= ucfirst($event_type) ?>)</h4>
        <table class="table table-bordered text-center mt-2">
          <thead class="table-dark">
            <tr><th>Rank</th><th>Chest No</th><th>Name</th><th>School</th><th>Score</th></tr>
          </thead>
          <tbody>
            <?php
            $rank = 1;
            while ($r = $winners->fetch_assoc()) {
              echo "<tr>
                      <td><strong>#{$rank}</strong></td>
                      <td>{$r['chest_number']}</td>
                      <td>{$r['name']}</td>
                      <td>{$r['school_name']}</td>
                      <td>{$r['score']}</td>
                    </tr>";
              $rank++;
            }
            ?>
          </tbody>
        </table>
      </div>
  <?php
    }
  } else {
    echo "<p class='alert alert-warning'>No results found yet.</p>";
  }
  ?>
  <a href="admin_dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>
</body>
</html>
