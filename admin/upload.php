<?php
$servername="localhost";
$username="root";
$password="";
$dbname="sports_gallery";

$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$message = "";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $event = $_POST["event_name"];
    $dir="uploads/";
    if(!is_dir($dir)) mkdir($dir,0777,true);

    // Upload images
    if(isset($_FILES["images"])){
        foreach($_FILES["images"]["tmp_name"] as $key=>$tmp){
            $file=basename($_FILES["images"]["name"][$key]);
            $target=$dir.$file;
            if(move_uploaded_file($tmp,$target)){
                $stmt=$conn->prepare("INSERT INTO images (event_name,image_path) VALUES (?,?)");
                $stmt->bind_param("ss",$event,$target);
                $stmt->execute();
            }
        }
        $message .= "Images uploaded successfully!<br>";
    }

    // Upload videos
    if(isset($_FILES["videos"])){
        foreach($_FILES["videos"]["tmp_name"] as $key=>$tmp){
            $file=basename($_FILES["videos"]["name"][$key]);
            $target=$dir.$file;
            if(move_uploaded_file($tmp,$target)){
                $stmt=$conn->prepare("INSERT INTO videos (event_name,video_path) VALUES (?,?)");
                $stmt->bind_param("ss",$event,$target);
                $stmt->execute();
            }
        }
        $message .= "Videos uploaded successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Event Media</title>
<style>
body{
    font-family:Arial;
    background:#f0f4f8;
    text-align:center;
    margin:0;
    padding:0;}
header{background: linear-gradient(90deg, #ff9a9e, #8e44ad);
  color: white;
  padding: 15px;
  text-align: center;
  font-size: 24px;
  font-weight: bold;
  border-radius: 8px;}
form{
    background:#fff;
    padding:20px;
    border-radius:
    10px;margin:30px auto;
    width:400px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);}
select,input[type=file],button{width:100%;padding:10px;margin:10px 0;border-radius:5px;border:1px solid #ccc;}
button{background:#9400D3;
    color:#fff;
    border:none;
    cursor:pointer;
    transition:0.3s;
    width:30%;
    margin:10px 1%;}
button:hover{background:#5a32a3;}
.message{color:green;
font-weight:bold;
margin:15px 0;}
</style>
</head>
<body>
<header>🏃 Admin: Upload Event Media</header>

<?php if(!empty($message)) echo "<div class='message'>$message</div>"; ?>

<form method="POST" enctype="multipart/form-data">
<div style="text-align: left;">
<label for="event_name" style="font-weight: bold; color: #007bff;">Select Event</label>
</div>
<select name="event_name" required>
<option value="">Select Event</option>
<option value="100m">100m</option>
<option value="relay">Relay</option>
<option value="Long Jump">Long Jump</option>
<option value="Hammer Throw">Hammer Throw</option>
<option value="Disk Throw">Disk Throw</option>
<option value="Shot Put">Shot Put</option>
<option value="Javeline Throw">Javeline Throw</option>
<option value="Hurdles">Hurdles</option>
</select>

<div style="text-align: left;">
  <label for="images" style="font-weight: bold; color: #007bff;">Upload Images</label>
  <input type="file" id="images" name="images[]" multiple accept="image/*">

  <label for="videos" style="font-weight: bold; color: #007bff;">Upload Videos</label>
  <input type="file" name="videos[]" multiple accept="video/*">
</div>
<button type="submit">Upload Media</button>
</form>

<a href="gallery.php"><button>View Gallery</button></a>
</body>
</html>
