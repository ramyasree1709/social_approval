<?php
include "config.php";
session_start();

$id = $_GET['id'];
$sql = "SELECT * FROM posts WHERE id='$id'";
$result = mysqli_query($conn,$sql);
$post = mysqli_fetch_assoc($result);

$images = explode(",", $post['image']);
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
max-width:980px;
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
font-size:40px;
font-weight:700;
color:#fff;
}

.back{
display:inline-block;
padding:14px 28px;
background:#fff;
color:#2f2b5a;
text-decoration:none;
border-radius:12px;
font-size:17px;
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
padding:24px 24px 24px 34px;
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

.post-body{
display:flex;
gap:20px;
align-items:stretch;
}

/* Thumbnail column */

.thumbs{
display:flex;
flex-direction:column;
gap:12px;
max-height:480px;
overflow-y:auto;
flex-shrink:0;
}

.thumb{
width:84px;
height:84px;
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
height:480px;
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
}

.count-tag{
position:absolute;
bottom:12px;
right:12px;
background:#2f2b5a;
color:#fff;
font-size:16px;
font-weight:700;
padding:5px 14px;
border-radius:10px;
}

/* Details column */

.details{
width:270px;
flex-shrink:0;
display:flex;
flex-direction:column;
justify-content:space-between;
gap:22px;
text-align:left;
}

.dept{
font-size:15px;
font-weight:700;
letter-spacing:1.5px;
color:#9a8fc4;
text-transform:uppercase;
margin-bottom:8px;
}

.content-text{
font-size:26px;
font-weight:700;
color:#2f2b5a;
margin:0 0 16px;
line-height:1.35;
word-wrap:break-word;
}

.badge{
display:inline-block;
background:#fff1d6;
color:#a8741a;
font-size:16px;
font-weight:700;
padding:8px 16px;
border-radius:20px;
}

/* Action buttons */

.action-col{
display:flex;
flex-direction:column;
gap:12px;
}

.action-col a{
text-decoration:none;
display:block;
}

button{
width:100%;
padding:15px 16px;
background:#2f2b5a;
color:#fff;
border:none;
border-radius:12px;
cursor:pointer;
font-size:18px;
font-weight:600;
box-shadow:0 3px 8px rgba(0,0,0,0.2);
transition:transform 0.2s ease;
}

button:hover{
transform:translateY(-2px);
}

button:active{
transform:translateY(0);
}

.accept{
background:#22b36b;
}

.reject{
background:#e5484d;
}

.schedule{
background:#f5a623;
color:#2f2b5a;
}

@media(max-width:760px){
.container{padding:16px;}
h2{font-size:30px;}
.post-body{flex-direction:column;}
.thumbs{flex-direction:row;max-height:none;overflow-x:auto;overflow-y:hidden;order:2;}
.image-wrap{height:340px;order:1;}
.thumb{width:64px;height:64px;}
.details{width:100%;order:3;}
}

</style>

<script>
let index=0;
let images=<?php echo json_encode($images); ?>;

function showImage(){
document.getElementById("slider").src="uploads/"+images[index];
}

function nextImage(){
if(index<images.length-1){
index++;
showImage();
}
}

function prevImage(){
if(index>0){
index--;
showImage();
}
}
</script>

</head>

<body>

<div class="container">

<div class="panel-top">

<div>
<div class="page-label">APPROVAL MANAGEMENT</div>
<h2>View Post</h2>
</div>

<a href="pending.php" class="back">&#8592; Back</a>

</div>

<div class="post-card">

<div class="post-body">

<?php if(count($images) > 1){ ?>
<div class="thumbs" id="thumbs">
<?php foreach($images as $t => $img){ ?>
<img class="thumb<?php echo $t==0 ? ' active' : ''; ?>" src="uploads/<?php echo trim($img); ?>" onclick="goTo(<?php echo $t; ?>)">
<?php } ?>
</div>
<?php } ?>

<div class="image-wrap">

<div class="image-bg" id="imageBg" style="background-image:url('uploads/<?php echo trim($images[0]); ?>')"></div>

<div id="viewer">
<img id="mainImg" src="uploads/<?php echo trim($images[0]); ?>">
</div>

<?php if(count($images) > 1){ ?>
<div class="count-tag" id="countTag">1 / <?php echo count($images); ?></div>
<?php } ?>

</div>

<div class="details">

<div>
<div class="dept"><?php echo $post['department']; ?></div>
<p class="content-text"><?php echo $post['content']; ?></p>
<span class="badge">⏳ Awaiting Review</span>
</div>

<div class="action-col">

<!-- EXISTING ACCEPT BUTTON - NOT CHANGED -->

<a href="update_status.php?id=<?php echo $id; ?>&status=Accepted">
<button class="accept">Accepted</button>
</a>

<!-- EXISTING REJECT BUTTON - NOT CHANGED -->

<a href="reject_reason.php?id=<?php echo $id; ?>">
<button class="reject">Rejected</button>
</a>

<!-- NEW SCHEDULE BUTTON -->

<a href="schedule_post.php?id=<?php echo $id; ?>">
<button class="schedule">Schedule Post</button>
</a>

</div>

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

</script>

</div>

</body>
</html>