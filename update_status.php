<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "config.php";
include "social_auto_post.php";

$id = $_GET['id'];
$status = $_GET['status'];

// Get post details
$result = mysqli_query($conn, "SELECT * FROM posts WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

$image = $row['image'];
$content = $row['content'];

// IF ACCEPTED
if($status == "Accepted"){

    autoPostToSocial($image, $content);

    mysqli_query($conn, "UPDATE posts SET status='Accepted' WHERE id='$id'");
}

// IF REJECTED
if($status == "Rejected"){
    header("Location: reject_reason.php?id=$id");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Status Updated</title>
<style>
body{
font-family:Arial;
text-align:center;
background:#f2f2f2;
}

.container{
width:500px;
margin:100px auto;
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

.success{
color:green;
font-size:20px;
font-weight:bold;
}

.back{
padding:12px 30px;
margin-top:20px;
font-size:16px;
border:none;
border-radius:6px;
cursor:pointer;
background:gray;
color:white;
}
</style>
</head>

<body>

<div class="container">

<div class="success">
Post Uploaded Successfully to Instagram,Facebook and linkedin  ✅
</div>

<br>

<a href="principal.php">
<button class="back">Back to Dashboard</button>
</a>

</div>

</body>
</html>