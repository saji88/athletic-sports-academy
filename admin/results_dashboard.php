<?php
include("config.php");

// Fetch all categories
$categories = [
    'U10' => [0, 10],
    'U12' => [11, 12],
    'U14' => [13, 14],
    'U16' => [15, 16],
];

$results_by_category = [];

foreach ($categories as $cat => $age_range) {
    $min_age = $age_range[0];
    $max_age = $age_range[1];

    // Join results with athletes_detail to filter by category
    $sql = "SELECT r.*, a.age 
            FROM results r 
            JOIN athletes_detail a ON r.chest_number = a.chest_number
            WHERE a.age BETWEEN $min_age AND $max_age 
            ORDER BY r.events, r.score ASC"; // ASC for running (time), will fix below per event type

    $res = $conn->query($sql);

    $results_by_category[$cat] = [];
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $results_by_category[$cat][] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🏆 Results Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fc; font-family:'Poppins', sans-serif; padding:20px;}
.card { border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:20px;}
h4 { margin-bottom:15px; }
table th, table td { vertical-align: middle; text-align:center;}
.btn-cert { margin-bottom:20px; }
</style>
</head>
<body>
<div class="container">
  <h2 class="mb-4 text-center">🏆 Results Dashboard</h2>

  <?php foreach($results_by_category as $cat => $results): ?>
    <div class="card p-3">
      <h4><?= $cat ?> Category</h4>
      <?php if(!empty($results)): ?>
        <?php
        // Group by event
        $events_grouped = [];
        foreach($results as $r) {
            $events_grouped[$r['events']][] = $r;
        }
        ?>

        <?php foreach($events_grouped as $event_name => $athletes): ?>
          <h5 class="mt-3"><?= htmlspecialchars($event_name) ?></h5>
          <table class="table table-bordered table-hover">
            <thead class="table-dark">
              <tr>
                <th>Rank</th>
                <th>Chest Number</th>
                <th>Name</th>
                <th>School</th>
                <th>Score</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Determine event type
              $event_type = $athletes[0]['event_type'];
              // Sort: running (time) lowest wins, field (distance) highest wins
              usort($athletes, function($a, $b) use($event_type){
                  return ($event_type=='time') ? ($a['score'] <=> $b['score']) : ($b['score'] <=> $a['score']);
              });
              $rank = 1;
              foreach($athletes as $ath):
              ?>
                <tr <?= $rank <= 3 ? 'class="table-success"' : '' ?>>
                  <td><?= $rank ?></td>
                  <td><?= $ath['chest_number'] ?></td>
                  <td><?= htmlspecialchars($ath['name']) ?></td>
                  <td><?= htmlspecialchars($ath['school_name']) ?></td>
                  <td><?= $ath['score'] ?></td>
                </tr>
              <?php $rank++; endforeach; ?>
            </tbody>
          </table>
          <!-- Generate Certificates Button for this Event -->
          <form method="POST" action="generate_certificates.php">
            <input type="hidden" name="category" value="<?= $cat ?>">
            <input type="hidden" name="event_name" value="<?= htmlspecialchars($event_name) ?>">
            <button type="submit" class="btn btn-warning btn-cert">🎖️ Generate Certificates</button>
          </form>
        <?php endforeach; ?>

      <?php else: ?>
        <p>No results available for this category yet.</p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<a href="admin_dashboard.php" class="btn btn-secondary mt-3">⬅ Back to Dashboard</a>
</div>
</body>
</html>
