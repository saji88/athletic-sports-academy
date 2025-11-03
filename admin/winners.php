<?php
$servername="localhost";
$username="root";
$password="";
$dbname="sports_gallery";

$conn = new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$events=["100m"=>"asc","relay"=>"asc","longjump"=>"desc","highjump"=>"desc","Shot Put"=>"desc","Disk Throw"=>"desc","Hammer Throw"=>"desc","Javeline Throw"=>"desc","Hurdles"=>"asc"];
?>
<!DOCTYPE html>
<html>
<head>
<title>Event Winners</title>
<style>
body{font-family:Arial;background:#f0f4f8;margin:0;padding:0;}
header{background: linear-gradient(90deg, #ff9a9e, #8e44ad);
  color: white;
  padding: 15px;
  text-align: center;
  font-size: 24px;
  font-weight: bold;
  border-radius: 8px;}
.event-container{margin:30px;background:#fff;padding:15px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.event-name{font-weight:bold;font-size:22px;margin-bottom:15px;color:#333;text-align:left;}
.winner-row{display:flex;justify-content:space-around;align-items:flex-start;gap:20px;}
.winner{display:flex;flex-direction:column;align-items:center;width:180px;background:#EEE8AA;padding:10px;border-radius:8px;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
.winner img{width:100px;height:100px;object-fit:cover;border-radius:50%;margin-bottom:8px;}
.position{font-weight:bold;font-size:20px;margin-bottom:5px;}
.name{font-weight:bold;margin-bottom:10px;}
.score{color:black;font-weight:bold;}
</style>
</head>
<body>
<header>🏆 Sports Event Winners</header>

<?php
foreach($events as $event=>$order){
    echo "<div class='event-container'>";
    echo "<div class='event-name'>".strtoupper($event)."</div>";
    echo "<div class='winner-row'>";
    $stmt=$conn->prepare("SELECT participant_name, score_or_time, image_path FROM results WHERE event_name=? ORDER BY score_or_time $order LIMIT 3");
    $stmt->bind_param("s",$event);
    $stmt->execute();
    $res=$stmt->get_result();
    $pos=1;
    while($row=$res->fetch_assoc()){
        $imgTag=$row['image_path'] ? "<img src='{$row['image_path']}'>" : "<img src='placeholder.png'>";
        $medal = ($pos==1?'🥇':($pos==2?'🥈':'🥉'));
        echo "<div class='winner'>
                <div class='position'>$medal</div>
                $imgTag
                <div class='name'>{$row['participant_name']}</div>
                <div class='score'>{$row['score_or_time']}</div>
              </div>";
        $pos++;
    }
    echo "</div></div>";
}
?>
</body>
</html>
