<?php
include "config.php";
session_start();

$result = mysqli_query($conn,
"SELECT * FROM posts 
 WHERE status='Accepted' 
 OR status='Rejected'");
?>

<!DOCTYPE html>
<html>
<head>
<title>View List</title>

<style>

body{
    font-family:Arial;
    margin:0;
    background:linear-gradient(135deg,#D0BDF4,#A0D2EB);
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

img{
    width:80px;
    height:80px;
    border-radius:8px;
}

.image-box{
    position: relative;
    display: inline-block;
}

.multi-icon{
    position: absolute;
    bottom: 0;
    right: 0;
    background: rgba(0,0,0,0.7);
    color: white;
    font-size: 12px;
    padding: 2px 6px;
    border-radius: 6px;
}


/* STATUS COLORS */
.status{
    padding:6px 12px;
    border-radius:8px;
    color:white;
    font-weight:bold;
}

.accepted{
    background-color:#2ecc71;   /* Green */
}

.rejected{
    background-color:#e74c3c;   /* Red */
}

.pending{
    background-color:#f39c12;   /* Orange */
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

<h2>View List</h2>

<table>

<tr>
<th>S.No</th>
<th>Department</th>
<th>Image</th>
<th>Content</th>
<th>Status</th>
</tr>

<?php
$i=1;
while($row=mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $i++; ?></td>

<td><?php echo $row['department']; ?></td>


 <td>
<div class="image-box">

<?php
// Get multiple images from DB
$imgs = explode(",", $row['image']); // column name = images

$first = trim($imgs[0]); // first image
$count = count($imgs);   // total images
?>

<img src="uploads/<?php echo $first; ?>">

<?php if($count > 1){ ?>
<div class="multi-icon">📷 <?php echo $count; ?></div>
<?php } ?>

</div>
</td>



<td><?php echo $row['content']; ?></td>

<td>
<?php
$status = strtolower($row['status']);

if($status == "accepted"){
    echo "<span class='status accepted'>Accepted</span>";
}
else if($status == "rejected"){
    echo "<span class='status rejected'>Rejected</span>";
}
else{
    echo "<span class='status pending'>Pending</span>";
}
?>
</td>

</tr>

<?php } ?>

</table>

<a href="principal.php" class="back">Back to Dashboard</a>

</body>
</html>
