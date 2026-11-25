<?php
include "config.php";
session_start();

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM posts WHERE id=$id");

if(!$result){
die("Query Error: ".mysqli_error($conn));
}

$post = mysqli_fetch_assoc($result);
$images = explode(",", $post['image']);
$image_count = count($images);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Post</title>

<style>

*{
box-sizing:border-box;
}

body{
font-family:'Segoe UI', Arial, sans-serif;
background:#0a0e1a;
text-align:center;
margin:0;
min-height:100vh;
padding:60px 0 50px;
}

/* ===== Main dark panel ===== */

.container{
width:92%;
max-width:940px;
margin:0 auto;
background:#2f2b5a;
border-radius:24px;
padding:30px;
box-shadow:0 14px 36px rgba(0,0,0,0.4);
text-align:left;
}

.panel-top{
display:flex;
justify-content:space-between;
align-items:center;
gap:12px;
margin-bottom:22px;
}

.page-label{
font-size:15px;
font-weight:700;
letter-spacing:3px;
color:#f5a623;
margin-bottom:8px;
}

.panel-top h2{
margin:0;
font-size:38px;
font-weight:700;
color:#fff;
}

.back{
display:inline-block;
padding:13px 26px;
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

/* ===== White post card ===== */

.post-card{
position:relative;
background:#fff;
width:100%;
padding:22px 22px 22px 32px;
border-radius:18px;
overflow:hidden;
box-shadow:0 6px 16px rgba(0,0,0,0.25);
}

.post-card::before{
content:"";
position:absolute;
left:0;
top:0;
bottom:0;
width:9px;
background:#f5a623;
}

.post-card.is-accepted::before{background:#22b36b;}
.post-card.is-rejected::before{background:#e5484d;}

.post-body{
display:flex;
gap:18px;
align-items:stretch;
}

/* Thumbnail column */

.thumbs{
display:flex;
flex-direction:column;
gap:10px;
max-height:420px;
overflow-y:auto;
flex-shrink:0;
}

.thumb{
width:76px;
height:76px;
border-radius:12px;
object-fit:cover;
cursor:pointer;
opacity:0.6;
border:2px solid transparent;
background:#f6f4fc;
transition:opacity 0.2s ease, border-color 0.2s ease;
}

.thumb:hover{
opacity:1;
}

.thumb.active{
opacity:1;
border-color:#2f2b5a;
}

/* Main image (full image, sides filled with soft blurred copy) */

.image-wrap{
position:relative;
flex:1;
min-width:0;
height:420px;
border-radius:16px;
overflow:hidden;
background:#e6e1f5;
}

.image-bg{
position:absolute;
top:-20px;
left:-20px;
right:-20px;
bottom:-20px;
background-size:cover;
background-position:center;
filter:blur(18px);
opacity:0.75;
}

#viewer{
position:absolute;
top:0;
left:0;
right:0;
bottom:0;
}

#viewer img{
width:100%;
height:100%;
object-fit:contain;
display:block;
-webkit-user-select:none;
user-select:none;
}

.count-tag{
position:absolute;
top:12px;
right:12px;
background:#2f2b5a;
color:#fff;
font-size:15px;
font-weight:700;
padding:4px 13px;
border-radius:10px;
}

/* arrow buttons (overlay) */

.arrow{
position:absolute;
top:50%;
transform:translateY(-50%);
width:38px;
height:38px;
border-radius:50%;
background:#2f2b5a;
color:#fff;
border:none;
cursor:pointer;
font-size:16px;
display:flex;
align-items:center;
justify-content:center;
box-shadow:0 3px 8px rgba(0,0,0,0.35);
transition:background 0.2s ease;
padding:0;
margin:0;
}

.arrow:hover{
background:#f5a623;
}

.arrow.left{left:10px;}
.arrow.right{right:10px;}

/* Details column */

.details{
width:230px;
flex-shrink:0;
display:flex;
flex-direction:column;
gap:16px;
text-align:left;
}

.dept{
font-size:14px;
font-weight:700;
letter-spacing:1.4px;
color:#9a8fc4;
text-transform:uppercase;
margin-bottom:6px;
}

.content-text{
font-size:24px;
font-weight:700;
color:#2f2b5a;
margin:0;
line-height:1.3;
word-wrap:break-word;
}

.field-label{
font-size:12px;
font-weight:700;
letter-spacing:1.3px;
color:#9a8fc4;
text-transform:uppercase;
margin-bottom:8px;
}

/* chips */

.chip-row{
display:flex;
flex-wrap:wrap;
gap:8px;
}

.chip{
display:inline-flex;
align-items:center;
gap:6px;
background:#ece9f7;
color:#3c3489;
font-size:14px;
font-weight:700;
padding:6px 14px;
border-radius:20px;
}

.chip svg{
width:16px;
height:16px;
fill:#6f5ce0;
}

/* content strip */

.content-box{
margin-top:20px;
background:#f6f4fc;
border-radius:14px;
padding:16px 20px;
text-align:left;
}

.content-box p{
margin:0;
font-size:16px;
line-height:1.6;
color:#4a4570;
word-wrap:break-word;
}

/* status */

.status-pill{
display:inline-block;
padding:8px 18px;
border-radius:20px;
font-size:16px;
font-weight:700;
}

.status-accepted{
background:#dff6ea;
color:#157347;
}

.status-rejected{
background:#fde4e5;
color:#b3262b;
}

.status-pending{
background:#fff1d6;
color:#a8741a;
}

.reason-text{
margin:0;
background:#fde4e5;
color:#7a1d21;
border-radius:12px;
padding:12px 14px;
font-size:15px;
line-height:1.45;
word-wrap:break-word;
}

@media(max-width:760px){
.container{padding:18px;}
.panel-top h2{font-size:30px;}
.post-body{flex-direction:column;}
.thumbs{flex-direction:row;max-height:none;overflow-x:auto;overflow-y:hidden;order:2;}
.thumb{width:62px;height:62px;}
.image-wrap{height:320px;order:1;}
.details{width:100%;order:3;}
}

</style>
</head>

<body>

<div class="container">

<div class="panel-top">

<div>
<div class="page-label">POST MANAGEMENT</div>
<h2>View Post</h2>
</div>

<a href="view_list.php" class="back">&#8592; Back</a>

</div>

<?php
$cardClass = "";
if($post['status']=="Accepted"){ $cardClass = "is-accepted"; }
else if($post['status']=="Rejected"){ $cardClass = "is-rejected"; }
?>

<div class="post-card <?php echo $cardClass; ?>">

<div class="post-body">

<?php if(count($images) > 1){ ?>
<div class="thumbs" id="thumbs">
<?php foreach($images as $t => $img){ ?>
<img class="thumb<?php echo $t==0 ? ' active' : ''; ?>" src="uploads/<?php echo trim($img); ?>" onclick="goTo(<?php echo $t; ?>)">
<?php } ?>
</div>
<?php } ?>

<div class="image-wrap" id="slider">

<div class="image-bg" id="imageBg" style="background-image:url('uploads/<?php echo trim($images[0]); ?>')"></div>

<div id="viewer">
<img id="mainImg" src="uploads/<?php echo trim($images[0]); ?>" draggable="false">
</div>

<?php if(count($images) > 1){ ?>

<button class="arrow left" onclick="prev()" aria-label="Previous image">&#8592;</button>
<button class="arrow right" onclick="next()" aria-label="Next image">&#8594;</button>

<div class="count-tag" id="countTag">1 / <?php echo count($images); ?></div>

<?php } ?>

</div>

<div class="details">

<div>
<div class="dept"><?php echo $post['department']; ?> Department</div>
<p class="content-text"><?php echo $post['content']; ?></p>
</div>

<div class="chip-row">

<span class="chip">
<svg viewBox="0 0 24 24"><path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zm8 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"/></svg>
<?php echo $image_count; ?> Photo<?php echo $image_count > 1 ? 's' : ''; ?>
</span>

</div>

<div>

<div class="field-label">Status</div>

<?php
if($post['status']=="Accepted"){
echo "<span class='status-pill status-accepted'>Accepted</span>";
}
else if($post['status']=="Rejected"){
echo "<span class='status-pill status-rejected'>Rejected</span>";

if(!empty($post['reject_reason'])){
echo "<p class='reason-text' style='margin-top:12px;'><b>Reason:</b> ".$post['reject_reason']."</p>";
}
}
else{
echo "<span class='status-pill status-pending'>Pending</span>";
}
?>

</div>

</div>

</div>

<div class="content-box">
<div class="field-label">Content</div>
<p><?php echo $post['content']; ?></p>
</div>

</div>

</div>

<script>

var imgs = <?php echo json_encode($images); ?>;
var i = 0;

function setMain(){
var src = "uploads/" + imgs[i].trim();
document.getElementById("mainImg").src = src;
document.getElementById("imageBg").style.backgroundImage = "url('" + src + "')";

var thumbs = document.querySelectorAll("#thumbs .thumb");
for(var t=0; t<thumbs.length; t++){
thumbs[t].className = "thumb" + (t===i ? " active" : "");
}

var tag = document.getElementById("countTag");
if(tag){
tag.innerHTML = (i+1) + " / " + imgs.length;
}
}

function goTo(n){
i = n;
setMain();
}

function next(){
i = (i+1) % imgs.length;
setMain();
}

function prev(){
i = (i-1+imgs.length) % imgs.length;
setMain();
}

/* Swipe support (touch + mouse drag) */
var box = document.getElementById("slider");
var startX = null;

box.addEventListener("touchstart", function(e){
startX = e.touches[0].clientX;
}, {passive:true});

box.addEventListener("touchend", function(e){
if(startX === null){ return; }
var diff = e.changedTouches[0].clientX - startX;
if(imgs.length > 1 && Math.abs(diff) > 40){ if(diff < 0){ next(); }else{ prev(); } }
startX = null;
});

box.addEventListener("mousedown", function(e){
startX = e.clientX;
});

box.addEventListener("mouseup", function(e){
if(startX === null){ return; }
var diff = e.clientX - startX;
if(imgs.length > 1 && Math.abs(diff) > 40){ if(diff < 0){ next(); }else{ prev(); } }
startX = null;
});

</script>

</body>
</html>