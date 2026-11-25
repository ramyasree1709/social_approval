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

*{
box-sizing:border-box;
}

body{
margin:0;
font-family:'Segoe UI', Arial, sans-serif;
text-align:center;
background:#0a0e1a;
min-height:100vh;
padding:50px 0 50px;
}

/* ==========================================
   MAIN DARK PANEL
   ========================================== */

.panel{
width:92%;
max-width:1100px;
margin:0 auto;
background:#2f2b5a;
border-radius:24px;
padding:32px;
box-shadow:0 14px 36px rgba(0,0,0,0.4);
text-align:left;
}

.panel-top{
display:flex;
justify-content:space-between;
align-items:center;
gap:16px;
margin-bottom:24px;
}

.page-label{
font-size:15px;
font-weight:700;
letter-spacing:3px;
color:#f5a623;
margin-bottom:8px;
}

.panel h2{
margin:0;
font-size:38px;
font-weight:700;
color:#fff;
}

.back{
display:inline-block;
padding:13px 24px;
background:#fff;
color:#2f2b5a;
text-decoration:none;
border-radius:12px;
font-size:16px;
font-weight:600;
white-space:nowrap;
box-shadow:0 3px 10px rgba(0,0,0,0.2);
transition:transform 0.2s ease;
}

.back:hover{
transform:translateY(-2px);
}

/* ==========================================
   POST CARDS
   ========================================== */

.cards{
display:grid;
grid-template-columns:repeat(auto-fill, minmax(330px, 1fr));
gap:18px;
}

.card{
position:relative;
display:flex;
align-items:flex-start;
gap:18px;
background:#fff;
border-radius:16px;
padding:18px 20px 18px 28px;
overflow:hidden;
box-shadow:0 6px 16px rgba(0,0,0,0.25);
}

.card::before{
content:"";
position:absolute;
left:0;
top:0;
bottom:0;
width:8px;
background:#f5a623;
}

.card.is-accepted::before{background:#22b36b;}
.card.is-rejected::before{background:#e5484d;}

/* ==========================================
   IMAGE BOX
   ========================================== */

.image-box{
position:relative;
display:block;
flex-shrink:0;
width:100px;
height:100px;
border-radius:12px;
background:#fff1d6;
}

.image-box img{
width:100px;
height:100px;
border-radius:12px;
object-fit:cover;
display:block;
transition:transform 0.2s ease;
}

.image-box:hover img{
transform:scale(1.04);
}

/* stacked icon overlay */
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
flex:1;
}

.dept{
font-size:12px;
font-weight:700;
letter-spacing:1.2px;
color:#9a8fc4;
text-transform:uppercase;
margin-bottom:5px;
}

.content{
font-size:19px;
font-weight:700;
color:#2f2b5a;
margin-bottom:12px;
line-height:1.3;
word-wrap:break-word;
}

/* ==========================================
   STATUS BADGES
   ========================================== */

.accepted{
background:#dff6ea;
color:#157347;
padding:6px 15px;
border-radius:20px;
font-weight:700;
font-size:14px;
display:inline-block;
}

.rejected{
background:#fde4e5;
color:#b3262b;
padding:6px 15px;
border-radius:20px;
border:none;
cursor:pointer;
font-weight:700;
font-size:14px;
font-family:inherit;
transition:transform 0.2s ease;
}

.rejected:hover{
transform:translateY(-2px);
}

.pending{
background:#fff1d6;
color:#a8741a;
padding:6px 15px;
border-radius:20px;
font-weight:700;
font-size:14px;
display:inline-block;
}

.reason{
display:none;
margin-top:10px;
background:#fde4e5;
color:#7a1d21;
border-radius:10px;
padding:10px 12px;
font-weight:600;
font-size:14px;
line-height:1.4;
word-wrap:break-word;
}

.empty{
color:#c9c4ea;
font-size:17px;
padding:20px 0;
}

@media(max-width:600px){
.panel{padding:20px;}
.panel h2{font-size:30px;}
.panel-top{flex-direction:column;align-items:flex-start;}
.cards{grid-template-columns:1fr;}
}

</style>

<script>
function showReason(id){
var r = document.getElementById("reason"+id);

if(r.style.display==="block"){
r.style.display="none";
}else{
r.style.display="block";
}
}
</script>

</head>

<body>

<div class="panel">

<div class="panel-top">

<div>
<div class="page-label">POST MANAGEMENT</div>
<h2>History</h2>
</div>

<a href="hod_dashboard.php" class="back">Back to Dashboard</a>

</div>

<div class="cards">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<?php
$images = explode(",", $row['image']);
$first = trim($images[0]);
$count = count($images);

$cardClass = "";
if($row['status']=="Accepted"){ $cardClass = "is-accepted"; }
elseif($row['status']=="Rejected"){ $cardClass = "is-rejected"; }
?>

<div class="card <?php echo $cardClass; ?>">

<a href="view_history_post.php?id=<?php echo $row['id']; ?>" class="image-box">

<img src="uploads/<?php echo $first; ?>">

<?php if($count > 1){ ?>
<div class="multi-icon">📷 <?php echo $count; ?></div>
<?php } ?>

</a>

<div class="card-info">

<div class="dept"><?php echo $row['department']; ?></div>

<div class="content"><?php echo $row['content']; ?></div>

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

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>