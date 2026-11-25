<?php
include "config.php";
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Pending List</title>

<style>

*{
box-sizing:border-box;
}

body{
font-family:"Segoe UI", Arial, sans-serif;
margin:0;
background:#0a0e1a;
text-align:center;
min-height:100vh;
padding:30px 0 0;
}

/* ===== Main dark panel ===== */
.panel{
width:92%;
max-width:1250px;
margin:0 auto;
background:#2f2b5a;
border-radius:24px;
padding:36px 32px 32px;
box-shadow:0 20px 50px rgba(0,0,0,0.4);
text-align:left;
}

.panel-top{
display:flex;
justify-content:space-between;
align-items:flex-start;
gap:20px;
margin-bottom:26px;
}

.page-label{
font-size:14px;
font-weight:700;
letter-spacing:3px;
color:#f5a623;
margin-bottom:10px;
}

.panel h2{
margin:0;
font-size:36px;
font-weight:700;
color:#fff;
}

.back{
padding:14px 26px;
font-size:16px;
font-weight:600;
background:#fff;
color:#2f2b5a;
border:none;
border-radius:12px;
cursor:pointer;
text-decoration:none;
display:inline-block;
white-space:nowrap;
box-shadow:0 4px 12px rgba(0,0,0,0.2);
transition:transform 0.2s ease, box-shadow 0.2s ease;
}

.back:hover{
transform:translateY(-2px);
box-shadow:0 6px 16px rgba(0,0,0,0.3);
}

/* ===== Cards ===== */
.cards{
display:grid;
grid-template-columns:repeat(auto-fill, minmax(320px, 1fr));
gap:20px;
}

.card{
position:relative;
display:flex;
align-items:center;
gap:18px;
background:#fff;
border-radius:16px;
padding:20px 22px 20px 26px;
overflow:hidden;
box-shadow:0 8px 20px rgba(0,0,0,0.25);
}

.card::before{
content:"";
position:absolute;
left:0;
top:0;
bottom:0;
width:7px;
background:#f5a623;
}

.image-box{
position:relative;
display:block;
flex-shrink:0;
width:84px;
height:84px;
border-radius:12px;
background:#fff1d6;
}

.image-box img{
width:84px;
height:84px;
border-radius:12px;
object-fit:cover;
display:block;
}

.multi-icon{
position:absolute;
bottom:-6px;
right:-8px;
background:#2f2b5a;
color:#fff;
padding:3px 9px;
font-size:13px;
border-radius:8px;
font-weight:bold;
}

.card-info{
min-width:0;
}

.dept{
font-size:12px;
font-weight:700;
letter-spacing:1.2px;
color:#9a8fc4;
text-transform:uppercase;
margin-bottom:6px;
}

.content{
font-size:19px;
font-weight:700;
color:#2f2b5a;
margin-bottom:12px;
overflow:hidden;
text-overflow:ellipsis;
white-space:nowrap;
}

.badge{
display:inline-block;
background:#fff1d6;
color:#a8741a;
font-size:13px;
font-weight:700;
padding:6px 14px;
border-radius:20px;
}

.empty{
color:#c9c4ea;
font-size:16px;
padding:20px 0;
}

.footer{
width:92%;
max-width:1250px;
margin:28px auto 35px;
display:flex;
justify-content:space-between;
font-size:15px;
color:#8d96b3;
}

@media(max-width:600px){
.panel-top{flex-direction:column;}
.cards{grid-template-columns:1fr;}
}

</style>
</head>

<body>


<div class="panel">

<div class="panel-top">

<div>
<div class="page-label">
APPROVAL MANAGEMENT
</div>

<h2>
Pending Posts
</h2>
</div>

<a href="principal.php" class="back">
Back to Dashboard
</a>

</div>


<div class="cards">

<?php

$i=1;

$sql="SELECT * FROM posts WHERE status='pending'";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

$images = explode(",", $row['image']);

$first = trim($images[0]);

$count = count($images);

?>

<div class="card">

<a href="view_post.php?id=<?php echo $row['id']; ?>" class="image-box">

<img src="uploads/<?php echo $first; ?>">

<?php if($count > 1){ ?>

<div class="multi-icon">
📷 <?php echo $count; ?>
</div>

<?php } ?>

</a>

<div class="card-info">

<div class="dept">
<?php echo $row['department']; ?>
</div>

<div class="content">
<?php echo $row['content']; ?>
</div>

<span class="badge">
⏳ Awaiting Review
</span>

</div>

</div>

<?php $i++; } ?>

</div>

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