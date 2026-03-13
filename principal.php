<?php
session_start();
if(!isset($_SESSION['username'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Principal Dashboard</title>

<style>

body{
margin:0;
font-family:Arial;
background:linear-gradient(135deg,#D0BDF4,#A0D2EB);
text-align:center;
}

.header{
background:#494D5F;
color:white;
padding:25px;
position:relative;
}

.logout{
position:absolute;
right:20px;
top:20px;
padding:10px 20px;
background:#8458B3;
border:none;
color:white;
border-radius:8px;
cursor:pointer;
}

.container{
margin-top:80px;
background:#E5EAF5;
width:40%;
margin-left:auto;
margin-right:auto;
padding:40px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

button{
width:280px;
padding:15px;
margin:15px;
font-size:18px;
border:none;
border-radius:10px;
cursor:pointer;
color:white;
}

.pending{
background:#8458B3;
}

.view{
background:#494D5F;
}

button:hover{
opacity:0.85;
}

</style>
</head>

<body>

<div class="header">

<h1>Principal Dashboard</h1>

<a href="logout.php">
<button class="logout">Logout</button>
</a>

</div>

<div class="container">

<h2>Welcome Principal</h2>

<a href="pending.php">
<button class="pending">Pending List</button>
</a>

<br>

<a href="view_list.php">
<button class="view">View List</button>
</a>

</div>

</body>
</html>
