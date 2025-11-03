<?php
include 'admin_header.php';

// get events list
$evtQ = $conn->query("SELECT id,event_name,ranking_type FROM events ORDER BY event_name");
$events = $evtQ->fetch_all(MYSQLI_ASSOC);

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_score'])){
  $athlete_id = intval($_POST['athlete_id']);
  $event_id = intval($_POST['event_id']);
  $score = floatval($_POST['score']);

  // insert or update result
  $stmt = $conn->prepare("SELECT id FROM event_results WHERE athlete_id=? AND event_id=? LIMIT 1");
  $stmt->bind_param('ii',$athlete_id,$event_id); $stmt->execute(); $r = $stmt->get_result();
  if($row = $r->fetch_assoc()){
    $rid = $row['id'];
    $u = $conn->prepare("UPDATE event_results SET score=?, recorded_at=NOW() WHERE id=?"); $u->bind_param('di',$score,$rid); $u->execute();
  } else {
    $i = $conn->prepare("INSERT INTO event_results (athlete_id,event_id,score) VALUES (?,?,?)"); $i->bind_param('iid',$athlete_id,$event_id,$score); $i->execute();
  }

  // recompute positions for event
  $rt = $conn->query("SELECT ranking_type FROM events WHERE id = $event_id")->fetch_assoc()['ranking_type'] ?? 'ascending';
  $order = ($rt === 'ascending') ? 'ASC' : 'DESC';
  // fetch results sorted
  $res = $conn->query("SELECT id FROM event_results WHERE event_id = $event_id AND score IS NOT NULL ORDER BY score $order");
  $pos = 1;
  while($rr = $res->fetch_assoc()){
    $conn->query("UPDATE event_results SET position=$pos WHERE id=" . intval($rr['id']));
    $pos++;
  }
  header("Location: admin_results.php?event_id=$event_id");
  exit;
}

$selected_event_id = intval($_GET['event_id'] ?? ($events[0]['id'] ?? 0));
?>
<h3>Record Results</h3>

<form method="get" class="mb-3">
  <select name="event_id" class="form-select w-auto d-inline">
    <?php foreach($events as $ev): ?>
      <option <?= $ev['id']==$selected_event_id?'selected':'' ?> value="<?= $ev['id'] ?>"><?= htmlspecialchars($ev['event_name']).' ('.$ev['ranking_type'].')' ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-sm btn-primary">Show</button>
</form>

<?php
// list athletes registered for this event
$sql = "SELECT a.*, r.score, r.position, r.id AS result_id
        FROM athlete_events ae
        JOIN athletes_detail a ON a.id = ae.athlete_id
        LEFT JOIN event_results r ON r.athlete_id=a.id AND r.event_id = ae.event_id
        WHERE ae.event_id = ?
        ORDER BY a.name ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i',$selected_event_id);
$stmt->execute(); $res = $stmt->get_result();
?>
<table class="table table-sm">
  <thead class="table-dark"><tr><th>Name</th><th>School</th><th>Age</th><th>Existing Score</th><th>Position</th><th>Enter Score</th></tr></thead>
  <tbody>
  <?php while($r = $res->fetch_assoc()): ?>
    <tr>
      <td><?= $row['chest_number'] ?></td>
      <td><?=htmlspecialchars($r['name'])?></td>
      <td><?=htmlspecialchars($r['school_name'])?></td>
      <td><?= (int)$r['age'] ?></td>
      <td><?= $r['score'] !== null ? number_format((float)$r['score'],3) : '-' ?></td>
      <td><?= $r['position'] ? (int)$r['position'] : '-' ?></td>
      <td>
        <form method="post" style="display:inline-block">
          <input type="hidden" name="athlete_id" value="<?= $r['id'] ?>">
          <input type="hidden" name="event_id" value="<?= $selected_event_id ?>">
          <input name="score" class="form-control form-control-sm d-inline w-auto" style="display:inline-block" placeholder="e.g. 12.345" value="<?= $r['score'] !== null ? $r['score'] : '' ?>">
          <button name="save_score" class="btn btn-sm btn-success">Save</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include 'footer_inc.php'; ?>
