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

*{
box-sizing:border-box;
}

body{
font-family:"Segoe UI", Arial, sans-serif;
margin:0;
background:#2d2a55;
text-align:center;
min-height:100vh;
}

.header{
padding:32px 25px;
text-align:left;
position:relative;
}

.header-inner{
width:90%;
max-width:1250px;
margin:0 auto;
}

.page-label{
font-size:14px;
font-weight:700;
letter-spacing:3px;
color:#ffd166;
margin-bottom:8px;
}

.header h2{
margin:0;
font-size:36px;
font-weight:700;
color:white;
}

.back{
position:absolute;
right:25px;
top:50%;
transform:translateY(-50%);
padding:13px 26px;
font-size:15px;
font-weight:600;
background:white;
color:#2d2a55;
border:none;
border-radius:10px;
cursor:pointer;
text-decoration:none;
display:inline-block;
box-shadow:0 4px 14px rgba(0,0,0,0.25);
transition:transform 0.2s ease, box-shadow 0.2s ease;
}

.back:hover{
transform:translateY(-52%);
box-shadow:0 6px 18px rgba(0,0,0,0.3);
}

.grid-wrap{
width:92%;
max-width:1250px;
margin:40px auto 0;
display:grid;
grid-template-columns:repeat(2, 1fr);
gap:20px;
}

@media (max-width:800px){
.grid-wrap{
grid-template-columns:1fr;
}
}

.post-card{
background:#ffffff;
border-radius:16px;
padding:20px;
display:flex;
gap:16px;
text-align:left;
text-decoration:none;
box-shadow:0 10px 25px rgba(0,0,0,0.18);
transition:transform 0.2s ease, box-shadow 0.2s ease;
}

.post-card:hover{
transform:translateY(-4px);
box-shadow:0 16px 32px rgba(0,0,0,0.25);
}

.post-image{
position:relative;
flex-shrink:0;
}

.post-image img{
width:84px;
height:84px;
border-radius:12px;
object-fit:cover;
display:block;
}

.multi-icon{
position:absolute;
bottom:-6px;
right:-6px;
background:#2d2a55;
color:white;
font-size:11px;
padding:3px 7px;
border-radius:8px;
font-weight:bold;
}

.post-info{
flex:1;
display:flex;
flex-direction:column;
justify-content:center;
}

.post-dept{
color:#9a93c9;
font-size:11px;
font-weight:700;
letter-spacing:0.5px;
text-transform:uppercase;
margin:0 0 4px;
}

.post-content{
color:#2d2a55;
font-size:15px;
font-weight:700;
margin:0 0 10px;
}

.status{
display:inline-block;
padding:6px 16px;
border-radius:14px;
color:white;
font-size:12px;
font-weight:700;
width:fit-content;
}

.accepted{
background:#06d6a0;
}

.rejected{
background:#ef476f;
}

.pending{
background:#ffb703;
}

.footer{
width:92%;
max-width:1250px;
margin:30px auto 35px;
display:flex;
justify-content:space-between;
font-size:14px;
color:#b8b3e0;
}

</style>
</head>

<body>


<div class="header">

<a href="principal.php" class="back">
Back to Dashboard
</a>

<div class="header-inner">

<div class="page-label">
TRANSPARENCY
</div>

<h2>
Complete Approval History
</h2>

</div>

</div>


<div class="grid-wrap">

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<a href="view_post_details.php?id=<?php echo $row['id']; ?>" class="post-card">

<div class="post-image">

<?php

$imgs = explode(",", $row['image']);
$first = trim($imgs[0]);
$count = count($imgs);

?>

<img src="uploads/<?php echo $first; ?>">

<?php if($count > 1){ ?>
<div class="multi-icon">📷 <?php echo $count; ?></div>
<?php } ?>

</div>

<div class="post-info">

<p class="post-dept"><?php echo $row['department']; ?> Department</p>
<p class="post-content"><?php echo $row['content']; ?></p>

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

</div>

</a>

<?php } ?>

</div>


<div class="footer">

<span>
Social Media Approval System
</span>

<span>
Principal Panel
</span>

</div>


</body>
</html>