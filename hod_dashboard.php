<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>HOD Dashboard</title>

<style>

body{
margin:0;
font-family:Arial;
text-align:center;
background:linear-gradient(135deg,#A0D2EB,#D0BDF4);
}

/* Header */

.header{
background:#494D5F;
color:white;
padding:25px;
font-size:36px;
font-weight:bold;
}

.logout{
float:right;
background:#8458B3;
color:white;
padding:8px 15px;
border-radius:6px;
text-decoration:none;
font-size:14px;
}

.logout:hover{
opacity:0.8;
}

/* Welcome */

h2{
margin-top:40px;
color:#494D5F;
}

/* Buttons */

.btn{
display:block;
width:420px;
margin:35px auto;
padding:22px;
font-size:20px;
border:none;
border-radius:10px;
cursor:pointer;
color:white;
text-decoration:none;
box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

.upload{
background:#8458B3;
}

.history{
background:#A0D2EB;
color:#494D5F;
}

.btn:hover{
opacity:0.85;
}

</style>
</head>

<body>

<div class="header">
Social Media Approval System
<a href="logout.php" class="logout">Logout</a>
</div>

<h2>Welcome HOD</h2>

<a href="upload_post.php" class="btn upload">
Upload New Post
</a>

<a href="history.php" class="btn history">
History
</a>

</body>
</html>
