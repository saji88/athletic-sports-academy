<?php
include("config.php");

// Function to check if athlete is in top 3
function isTop3($chest) {
    global $conn;
    $top3 = $conn->query("
        SELECT chest_number 
        FROM results 
        ORDER BY 
            (CASE WHEN event_type='time' THEN score END) ASC,
            (CASE WHEN event_type='distance' THEN score END) DESC
        LIMIT 3
    ");
    $winners = [];
    while($r = $top3->fetch_assoc()) { $winners[] = $r['chest_number']; }
    return in_array($chest, $winners);
}

// Determine category by age
function getCategory($age) {
    if($age <= 10) return "U10";
    if($age <= 12) return "U12";
    if($age <= 14) return "U14";
    return "U16";
}

// Fetch athletes
if(isset($_GET['all']) && $_GET['all'] == 'true'){
    $athletes = $conn->query("SELECT * FROM athletes_detail WHERE chest_number IS NOT NULL ORDER BY chest_number ASC");
} elseif(isset($_GET['chest'])) {
    $chest = intval($_GET['chest']);
    $athletes = $conn->query("SELECT * FROM athletes_detail WHERE chest_number=$chest");
} else {
    die("No athlete specified.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Certificate</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.certificate {
    max-width: 800px;
    margin: 40px auto;
    padding: 40px;
    border: 2px solid #000;
    border-radius: 12px;
    text-align: center;
}
.certificate h1 { font-size: 2.5rem; font-weight: bold; margin-bottom: 1rem; }
.certificate h3, .certificate h4 { margin: 0.5rem 0; }
.certificate .logo { width: 100px; margin-bottom: 20px; }
.signature { display: flex; justify-content: space-between; margin-top: 60px; padding: 0 40px; }
.signature span { border-top: 1px solid #000; padding-top: 5px; display: inline-block; width: 150px; }
.events { margin-top: 20px; }
.page-break { page-break-after: always; }
.print-btn { margin: 20px 0; text-align: center; }
</style>
</head>
<body>



<?php while($athlete = $athletes->fetch_assoc()): 
    $top3 = isTop3($athlete['chest_number']);
    $category = getCategory($athlete['age']);
    $events = explode(",", $athlete['events']);
?>
<div class="certificate">
    <img src="http://localhost/athlet_login/images/logo.png" alt="Athletics Hub Logo" class="logo">

    <h1>Certificate of Achievement</h1>
    <?php if($top3): ?>
        <h4 class="text-success">🏅 Top 3 Winner</h4>
    <?php endif; ?>
    <h3><?= htmlspecialchars($athlete['name']) ?></h3>
    <h4>Chest Number: <?= $athlete['chest_number'] ?></h4>
    <h4>School: <?= htmlspecialchars($athlete['school_name']) ?></h4>
    <h4>Category: <?= $category ?></h4>

    <div class="events">
        <strong>Participated Events:</strong>
        <ul class="list-unstyled">
        <?php foreach($events as $ev): ?>
            <li><?= htmlspecialchars($ev) ?></li>
        <?php endforeach; ?>
        </ul>
    </div>

    <p class="mt-4">has successfully participated in the athletics events organized by Athletics Hub.</p>

    <div class="signature">
        <span>Coach</span>
        <span>Organizer</span>
    </div>
</div>
<div class="page-break"></div>
<?php endwhile; ?>

<div class="print-btn">
    <button class="btn btn-primary" onclick="window.print()">🖨️ Print Certificate</button>
</div>
</body>
</html>
