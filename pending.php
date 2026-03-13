<?php
include "config.php";
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Pending List</title>

<style>

body{
font-family:Arial;
margin:0;
background:linear-gradient(135deg,#A0D2EB,#D0BDF4);
text-align:center;
}

h2{
margin-top:30px;
color:#494D5F;
}

table{
width:90%;
margin:30px auto;
border-collapse:collapse;
background:#E5EAF5;
border-radius:10px;
overflow:hidden;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

th{
background:#494D5F;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #ccc;
}

tr:hover{
background:#D0BDF4;
}

.image-box{
position:relative;
display:inline-block;
}

.image-box img{
width:80px;
height:80px;
border-radius:8px;
object-fit:cover;
}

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

.back{
display:inline-block;
margin:20px;
padding:10px 20px;
background:#8458B3;
color:white;
text-decoration:none;
border-radius:8px;
}

.back:hover{
opacity:0.85;
}

</style>
</head>

<body>

<h2>Pending List</h2>

<table>

<tr>
<th>S.No</th>
<th>Department</th>
<th>Image</th>
<th>Content</th>
</tr>

<?php
$i=1;
$sql="SELECT * FROM posts WHERE status='pending'";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

$images = explode(",", $row['image']);
$first = trim($images[0]);
$count = count($images);
?>

<tr>
<td><?php echo $i++; ?></td>
<td><?php echo $row['department']; ?></td>

<td>
<a href="view_post.php?id=<?php echo $row['id']; ?>">

<div class="image-box">
<img src="uploads/<?php echo $first; ?>">

<?php if($count > 1){ ?>
<div class="multi-icon">📷 <?php echo $count; ?></div>
<?php } ?>

</div>

</a>
</td>

<td><?php echo $row['content']; ?></td>

</tr>

<?php } ?>

</table>

<a href="principal.php" class="back">Back to Dashboard</a>

</body>
</html>
