<?php
require 'config.php';
$result_id = intval($_GET['result_id'] ?? 0);
$format = $_GET['format'] ?? 'html';
if(!$result_id) die('Result id missing');

$sql = "SELECT r.*, a.name, a.school_name, a.photo, e.event_name FROM event_results r 
        JOIN athletes_detail a ON a.id=r.athlete_id
        JOIN events e ON e.id=r.event_id
        WHERE r.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i',$result_id);
$stmt->execute(); $res = $stmt->get_result();
$row = $res->fetch_assoc();
if(!$row) die('Not found');

$athlete = htmlspecialchars($row['name']);
$school = htmlspecialchars($row['school_name']);
$event = htmlspecialchars($row['event_name']);
$position = (int)$row['position'];
$score = number_format((float)$row['score'],3);
$date = date('d M Y');

$photo_html = '';
if($row['photo'] && file_exists(__DIR__.'/assets/images/'.$row['photo'])){
  $photo_html = '<img class="photo" src="'. 'assets/images/' . htmlspecialchars($row['photo']).'" style="position:absolute;right:70px;top:90px;width:100px;height:100px;object-fit:cover;border:4px solid #ccc">';
}

$cert_html = <<<HTML
<!doctype html><html><head><meta charset="utf-8"><title>Certificate</title>
<style>
body{font-family:Arial;padding:30px;text-align:center}
.certificate{border:8px solid #222;padding:40px;display:inline-block;width:800px;position:relative}
h1{margin:0;font-size:36px}
.sub{margin-top:10px;color:#333}
.info{margin-top:30px;font-size:18px}
.signature{margin-top:50px;text-align:left;padding-left:60px}
.photo{position:absolute;right:70px;top:90px;border:4px solid #ccc;width:100px;height:100px;object-fit:cover}
</style>
</head><body>
<div class="certificate">
$photo_html
<h1>Certificate of Achievement</h1>
<p class="sub">This is to certify that</p>
<h2>{$athlete}</h2>
<p class="info">Representing <strong>{$school}</strong><br>has secured <strong>{$position}</strong> place in <strong>{$event}</strong><br>with score/time {$score}</p>
<div class="signature"><p>______________________</p><p>Event Coordinator</p></div>
<p style="margin-top:20px;font-size:12px">Date: {$date}</p>
</div>
</body></html>
HTML;

if($format === 'html'){
    echo $cert_html;
    echo '<script>window.print()</script>';
    exit;
}

if($format === 'pdf'){
    // Dompdf
    if(!class_exists('Dompdf\Dompdf')){
        echo "<p><strong>Dompdf not installed.</strong> Install via composer: <code>composer require dompdf/dompdf</code></p>";
        echo $cert_html;
        exit;
    }
    require 'vendor/autoload.php';
    use Dompdf\Dompdf;
    $dompdf = new Dompdf();
    $dompdf->loadHtml($cert_html);
    $dompdf->setPaper('A4','landscape');
    $dompdf->render();
    $dompdf->stream("certificate_{$result_id}.pdf",["Attachment"=>true]);
    exit;
}
