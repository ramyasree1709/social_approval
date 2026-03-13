<?php
include "config.php";
session_start();

$msg="";

if(isset($_POST['upload'])){

$content=$_POST['content'];
$department=$_SESSION['department'];

$images=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

$stored=[];
$error=false;

for($i=0;$i<count($images);$i++){

if($images[$i]!=""){

$info=getimagesize($tmp[$i]);

if(!$info){
$msg="⚠ Invalid image file!";
$error=true;
break;
}

$filename = time()."_".$images[$i];
$destination = "uploads/".$filename;

// Create image from file
$source = null;

switch($info['mime']){
    case 'image/jpeg':
        $source = imagecreatefromjpeg($tmp[$i]);
        break;
    case 'image/png':
        $source = imagecreatefrompng($tmp[$i]);
        break;
    case 'image/gif':
        $source = imagecreatefromgif($tmp[$i]);
        break;
    default:
        $msg="⚠ Unsupported image format!";
        $error=true;
        break 2;
}

// Create blank 1080x1080 image
$resized = imagecreatetruecolor(1080,1080);

// Resize original into 1080x1080
imagecopyresampled(
    $resized,
    $source,
    0,0,0,0,
    1080,1080,
    $info[0],
    $info[1]
);

// Save resized image
imagejpeg($resized,$destination,100);

// Free memory
imagedestroy($source);
imagedestroy($resized);

$stored[] = $filename;
}
}

if(!$error && count($stored)>0){

$image_string=implode(",",$stored);

mysqli_query($conn,
"INSERT INTO posts(image,content,department,status)
VALUES('$image_string','$content','$department','pending')");

$msg="✅ Post uploaded successfully!";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Post</title>

<style>

body{
font-family:Arial;
margin:0;
background:#ffe5d9;
}

.box{
width:420px;
margin:80px auto;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
text-align:center;
}

input,textarea{
width:100%;
padding:12px;
margin:12px 0;
border-radius:8px;
border:1px solid #ccc;
font-size:15px;
}

button{
padding:14px;
width:100%;
background:#ff8fab;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:16px;
}

.back{
margin-top:10px;
background:#adb5bd;
}

button:hover{
opacity:0.9;
}

.msg{
color:red;
font-weight:bold;
}

</style>
</head>

<body>

<div class="box">

<h2>Upload New Post</h2>

<?php if($msg!=""){ ?>
<p class="msg"><?php echo $msg; ?></p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<input type="file" name="image[]" multiple required>

<textarea name="content"
placeholder="Enter content..."
required></textarea>

<button name="upload">Upload</button>

</form>

<br>

<a href="hod_dashboard.php">
<button class="back">Back to Dashboard</button>
</a>

</div>

</body>
</html>
