<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sports_gallery";

$conn = new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $event = $_POST["event_name"];
    $participant = $_POST["participant_name"];
    $score = $_POST["score_or_time"];
    
    $dir="participant_photos/";
    if(!is_dir($dir)) mkdir($dir,0777,true);
    $photo_path = NULL;

    if(isset($_FILES["photo"]) && $_FILES["photo"]["name"]!=""){
        $file = basename($_FILES["photo"]["name"]);
        $photo_path = $dir.$file;
        move_uploaded_file($_FILES["photo"]["tmp_name"],$photo_path);
    }

    $stmt = $conn->prepare("INSERT INTO results (event_name, participant_name, score_or_time, image_path) VALUES (?,?,?,?)");
    $stmt->bind_param("ssds",$event,$participant,$score,$photo_path);
    $stmt->execute();
    $message = "Participant added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Participant Result</title>
<style>
body{font-family:Arial;text-align:center;margin:0;padding:0;background:#f0f4f8;}
header{background: linear-gradient(90deg, #ff9a9e, #8e44ad);
  color: white;
  padding: 15px;
  text-align: center;
  font-size: 24px;
  font-weight: bold;
  border-radius: 8px;}
form{background:#fff;padding:20px;border-radius:10px;margin:30px auto;width:350px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
input,select,button{width:100%;padding:10px;margin:10px 0;border-radius:5px;border:1px solid #ccc;}
button{background:#9400D3;color:#fff;border:none;cursor:pointer;transition:0.3s;width:51%;margin:10px 1%;}
button:hover{background:#218838;}
.message{color:green;font-weight:bold;margin:15px 0;}
</style>
</head>
<body>
<header>🏅 Add Participant Result</header>
<?php if(!empty($message)) echo "<div class='message'>$message</div>"; ?>
<form method="POST" enctype="multipart/form-data">
<select name="event_name" required>
<option value="">Select Event</option>
<option value="100m">100m</option>
<option value="relay">Relay</option>
<option value="longjump">Long Jump</option>
<option value="Shot Put">Shot Put</option>
<option value="Disk Throw">Disk Throw</option>
<option value="Hammer Throw">Hammer Throw</option>
<option value="Javeline Throw">Javeline Throw</option>
<option value="Hurdles">Hurdles</option> 
</select>
<input type="text" name="participant_name" placeholder="Participant Name" required>
<input type="number" step="0.01" name="score_or_time" placeholder="Score / Time" required>
<input type="file" name="photo" accept="image/*">
<button type="submit">Add Participant</button>
</form>
<a href="winners.php"><button>View Winners</button></a>
<a href="gallery.php"><button>View Gallery</button></a>
</body>
</html>
