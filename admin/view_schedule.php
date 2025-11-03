<?php
include("../config.php");

$table = $_GET['table'] ?? '';

$validTables = [
  'event_schedule_under10',
  'event_schedule_under12',
  'event_schedule_under14',
  'event_schedule_under16'
];

if (!in_array($table, $validTables)) {
  die("<div class='alert alert-danger text-center m-3'>Invalid event schedule table</div>");
}

$result = $conn->query("SELECT * FROM $table");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Schedule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">
  <h5 class="text-center mb-3 text-primary fw-bold"><?= strtoupper(str_replace('_', ' ', $table)) ?></h5>

  <table class="table table-bordered table-hover table-striped align-middle">
    <thead class="table-dark">
      <tr>
        <?php
        if ($result->num_rows > 0) {
          $fields = array_keys($result->fetch_assoc());
          foreach ($fields as $field) {
            echo "<th>" . ucfirst(str_replace('_', ' ', $field)) . "</th>";
          }
          $result->data_seek(0);
        }
        ?>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          foreach ($row as $cell) {
            echo "<td>" . htmlspecialchars($cell) . "</td>";
          }
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='100%' class='text-center'>No records found</td></tr>";
      }
      ?>
    </tbody>
  </table>
</body>
</html>
