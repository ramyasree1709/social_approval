<?php
session_start();
include "config.php";

$id = $_GET['id'];

if(isset($_POST['submit'])){

$reason = $_POST['reason'];

mysqli_query($conn,
"UPDATE posts SET status='Rejected',
reject_reason='$reason'
WHERE id='$id'");

header("Location: pending.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reject Reason</title>

<style>
body{
font-family:Arial;
text-align:center;
background:#f2f2f2;
margin:0;
}

.header{
background:#494D5F;
color:white;
padding:20px;
font-size:28px;
}

textarea{
width:60%;
height:150px;
padding:10px;
font-size:16px;
margin-top:30px;
}

button{
padding:12px 25px;
font-size:16px;
border:none;
border-radius:6px;
cursor:pointer;
margin:10px;
}

.submit{
background:red;
color:white;
}

.back{
background:gray;
color:white;
}
</style>
</head>

<body>

<div class="header">
Enter Reject Reason
</div>

<form method="post">

<textarea name="reason"
placeholder="Enter reason for rejection..."
required></textarea>

<br>

<button class="submit"
name="submit">
Submit
</button>

<a href="pending.php">
<button type="button"
class="back">
Back
</button>
</a>

</form>

</body>
</html>
