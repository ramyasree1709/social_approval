<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

$result = mysqli_query($conn,"SELECT * FROM posts ORDER BY id DESC");

if(!$result){
    die("Query Error: ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>History</title>

<style>
body{
margin:0;
font-family:Arial;
text-align:center;
background:#f2f2f2;
}

.header{
background:#494D5F;
color:white;
padding:20px;
font-size:28px;
}

table{
width:90%;
margin:40px auto;
border-collapse:collapse;
background:white;
box-shadow:0 0 10px gray;
}

th,td{
padding:12px;
border:1px solid #ccc;
}

th{
background:#8458B3;
color:white;
}

.image-box{
position:relative;
display:inline-block;
}

.image-box img{
width:100px;
height:100px;
object-fit:cover;
border-radius:8px;
}

/* stacked icon overlay */
.multi-icon{
position:absolute;
top:5px;
right:5px;
background:rgba(0,0,0,0.6);
color:white;
padding:2px 6px;
font-size:12px;
border-radius:5px;
}

.accepted{
background:green;
color:white;
padding:6px 12px;
border-radius:6px;
}

.rejected{
background:red;
color:white;
padding:6px 12px;
border-radius:6px;
cursor:pointer;
}

.pending{
background:orange;
color:white;
padding:6px 12px;
border-radius:6px;
}

.reason{
display:none;
margin-top:8px;
color:black;
font-weight:bold;
}

.back{
width:300px;
margin-top:40px;
padding:20px 20px;
background: #b51f1f;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}
</style>

<script>
function showReason(id){
var r = document.getElementById("reason"+id);

if(r.style.display==="none"){
r.style.display="block";
}else{
r.style.display="none";
}
}
</script>

</head>

<body>

<div class="header">History</div>

<table>

<tr>
<th>Image</th>
<th>Content</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>

<?php
$images = explode(",", $row['image']);
$first = trim($images[0]);
$count = count($images);
?>

<a href="view_history_post.php?id=<?php echo $row['id']; ?>">

<div class="image-box">

<img src="uploads/<?php echo $first; ?>">

<?php if($count > 1){ ?>
<div class="multi-icon">📷 <?php echo $count; ?></div>
<?php } ?>

</div>

</a>

</td>

<td><?php echo $row['content']; ?></td>

<td>

<?php if($row['status']=="Accepted"){ ?>

<span class="accepted">Accepted</span>

<?php } elseif($row['status']=="Rejected"){ ?>

<button class="rejected"
onclick="showReason(<?php echo $row['id']; ?>)">
Rejected
</button>

<div class="reason"
id="reason<?php echo $row['id']; ?>">
Reason:
<?php echo $row['reject_reason']; ?>
</div>

<?php } else { ?>

<span class="pending">Pending</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

<a href="hod_dashboard.php">
<button class="back">Back to Dashboard</button>
</a>
<br><br>

</body>
</html>
