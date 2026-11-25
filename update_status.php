<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "config.php";
include "social_auto_post.php";

$id = $_GET['id'];
$status = $_GET['status'];

// Get post details
$result = mysqli_query($conn, "SELECT * FROM posts WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

$image = $row['image'];
$content = $row['content'];

// IF ACCEPTED
if($status == "Accepted"){

    // Suppress any raw echo/debug output coming from autoPostToSocial()
    ob_start();
    autoPostToSocial($image, $content);
    ob_end_clean();

    mysqli_query($conn, "UPDATE posts SET status='Accepted' WHERE id='$id'");
}

// IF REJECTED
if($status == "Rejected"){
    header("Location: reject_reason.php?id=$id");
    exit();
}

// For preview on this page
$images = explode(",", $image);
$first = trim($images[0]);
?>

<!DOCTYPE html>
<html>
<head>
<title>Status Updated</title>
<style>

*{
box-sizing:border-box;
}

body{
font-family:'Segoe UI', Arial, sans-serif;
text-align:center;
margin:0;
min-height:100vh;
background:#0a0e1a;
padding:60px 0 50px;
}

/* ===== Main dark panel ===== */

.container{
width:92%;
max-width:820px;
margin:0 auto;
background:#2f2b5a;
border-radius:24px;
padding:30px;
box-shadow:0 14px 36px rgba(0,0,0,0.4);
text-align:left;
}

.page-label{
font-size:15px;
font-weight:700;
letter-spacing:3px;
color:#f5a623;
margin-bottom:8px;
}

.container h2{
margin:0 0 20px;
font-size:38px;
font-weight:700;
color:#fff;
}

/* ===== White card ===== */

.card{
position:relative;
background:#fff;
padding:24px 24px 24px 36px;
border-radius:18px;
overflow:hidden;
box-shadow:0 6px 16px rgba(0,0,0,0.25);
display:flex;
gap:24px;
align-items:stretch;
}

.card::before{
content:"";
position:absolute;
left:0;
top:0;
bottom:0;
width:9px;
background:#f5a623;
}

/* Left: post summary */

.post-info{
flex:1;
min-width:0;
display:flex;
flex-direction:column;
gap:12px;
text-align:left;
}

.thumb-box{
position:relative;
height:210px;
border-radius:14px;
background:#f6f4fc;
overflow:hidden;
}

.thumb-box img{
width:100%;
height:100%;
object-fit:contain;
display:block;
-webkit-user-select:none;
user-select:none;
}

.slide-btn{
position:absolute;
top:50%;
transform:translateY(-50%);
width:34px;
height:34px;
border-radius:50%;
border:none;
background:#2f2b5a;
color:#fff;
font-size:15px;
cursor:pointer;
display:flex;
align-items:center;
justify-content:center;
padding:0;
box-shadow:0 3px 8px rgba(0,0,0,0.35);
transition:background 0.2s ease;
}

.slide-btn:hover{
background:#f5a623;
transform:translateY(-50%);
}

.slide-btn.left{left:8px;}
.slide-btn.right{right:8px;}

.dots{
position:absolute;
bottom:10px;
left:0;
right:0;
display:flex;
justify-content:center;
gap:6px;
}

.dot{
width:7px;
height:7px;
border-radius:4px;
background:rgba(47,43,90,0.35);
transition:width 0.2s ease, background 0.2s ease;
}

.dot.active{
width:20px;
background:#2f2b5a;
}

.count-tag{
position:absolute;
top:8px;
right:8px;
background:#2f2b5a;
color:#fff;
font-size:13px;
font-weight:700;
padding:3px 10px;
border-radius:8px;
}

.dept{
font-size:13px;
font-weight:700;
letter-spacing:1.3px;
color:#9a8fc4;
text-transform:uppercase;
}

.content-text{
font-size:22px;
font-weight:700;
color:#2f2b5a;
margin:2px 0 0;
line-height:1.3;
word-wrap:break-word;
}

.badge{
display:inline-block;
align-self:flex-start;
background:#dff6ea;
color:#157347;
font-size:13px;
font-weight:700;
padding:6px 13px;
border-radius:20px;
}

/* Right: result */

.result{
flex:1;
min-width:0;
display:flex;
flex-direction:column;
align-items:center;
text-align:center;
}

.check-circle{
width:56px;
height:56px;
border-radius:50%;
background:#22b36b;
display:flex;
align-items:center;
justify-content:center;
margin:0 auto 12px;
box-shadow:0 5px 14px rgba(34,179,107,0.4);
}

.check-circle svg{
width:28px;
height:28px;
fill:none;
stroke:white;
stroke-width:3;
stroke-linecap:round;
stroke-linejoin:round;
}

.success{
color:#2f2b5a;
font-size:22px;
font-weight:700;
margin:0 0 16px;
}

.platform-grid{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:10px;
width:100%;
margin:0 0 16px;
}

.platform-tile{
background:#f6f4fc;
border:1px solid #e5e0f0;
border-radius:12px;
padding:14px 8px;
transition:transform 0.2s ease, box-shadow 0.2s ease;
}

.platform-tile:hover{
transform:translateY(-3px);
box-shadow:0 6px 14px rgba(0,0,0,0.12);
}

.platform-tile svg{
width:30px;
height:30px;
}

.platform-tile p{
font-size:13px;
color:#2f2b5a;
margin:6px 0 0;
font-weight:600;
}

.result a{
display:block;
width:100%;
margin-top:auto;
text-decoration:none;
}

.back{
display:block;
width:100%;
padding:14px;
font-size:16px;
font-weight:600;
border:none;
border-radius:12px;
cursor:pointer;
background:#2f2b5a;
color:white;
box-shadow:0 3px 8px rgba(0,0,0,0.2);
transition:transform 0.2s ease;
}

.back:hover{
transform:translateY(-2px);
}

.back:active{
transform:translateY(0);
}

@media(max-width:700px){
.container{padding:20px;}
.container h2{font-size:30px;}
.card{flex-direction:column;padding:20px 18px 20px 28px;}
}

</style>
</head>

<body>

<div class="container">

<div class="page-label">APPROVAL MANAGEMENT</div>
<h2>Status Updated</h2>

<div class="card">

<div class="post-info">

<div class="thumb-box" id="slider">

<img id="mainImg" src="uploads/<?php echo $first; ?>" draggable="false">

<?php if(count($images) > 1){ ?>

<button type="button" class="slide-btn left" onclick="slide(-1)" aria-label="Previous image">&#8592;</button>
<button type="button" class="slide-btn right" onclick="slide(1)" aria-label="Next image">&#8594;</button>

<div class="count-tag" id="countTag">
1 / <?php echo count($images); ?>
</div>

<div class="dots" id="dots">
<?php for($d=0; $d<count($images); $d++){ ?>
<span class="dot<?php echo $d==0 ? ' active' : ''; ?>"></span>
<?php } ?>
</div>

<?php } ?>

</div>

<div>
<div class="dept"><?php echo $row['department']; ?></div>
<p class="content-text"><?php echo $row['content']; ?></p>
</div>

<span class="badge">✔ Accepted</span>

</div>


<div class="result">

<div class="check-circle">
<svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
</div>

<div class="success">
Successfully published
</div>

<div class="platform-grid">

<div class="platform-tile">
<svg viewBox="0 0 24 24">
<defs>
<linearGradient id="igGrad" x1="0%" y1="100%" x2="100%" y2="0%">
<stop offset="0%" stop-color="#feda75"/>
<stop offset="30%" stop-color="#d62976"/>
<stop offset="60%" stop-color="#962fbf"/>
<stop offset="100%" stop-color="#4f5bd5"/>
</linearGradient>
</defs>
<rect x="2" y="2" width="20" height="20" rx="6" fill="url(#igGrad)"/>
<rect x="6.5" y="6.5" width="11" height="11" rx="3.2" fill="none" stroke="white" stroke-width="1.6"/>
<circle cx="12" cy="12" r="3.1" fill="none" stroke="white" stroke-width="1.6"/>
<circle cx="17" cy="7" r="1.1" fill="white"/>
</svg>
<p>Instagram</p>
</div>

<div class="platform-tile">
<svg viewBox="0 0 24 24">
<rect x="2" y="2" width="20" height="20" rx="6" fill="#1877F2"/>
<path d="M15.5 8h-1.4c-.6 0-1.1.5-1.1 1.1V11h2.4l-.4 2.6h-2v6.9h-2.6V13.6H8.5V11H10V9.4c0-2 1.2-3.3 3.3-3.3H15.5V8z" fill="white"/>
</svg>
<p>Facebook</p>
</div>

<div class="platform-tile">
<svg viewBox="0 0 24 24">
<rect x="2" y="2" width="20" height="20" rx="6" fill="#0A66C2"/>
<circle cx="7.5" cy="8.2" r="1.4" fill="white"/>
<rect x="6.4" y="10.5" width="2.2" height="7.2" fill="white"/>
<path d="M11.3 10.5h2.1v1c.5-.8 1.4-1.2 2.4-1.2 1.9 0 3 1.2 3 3.6v3.8h-2.2v-3.4c0-1.1-.4-1.8-1.4-1.8-.8 0-1.3.5-1.5 1.1-.1.2-.1.5-.1.8v3.3h-2.2c0-.1.1-6.7.1-7.2z" fill="white"/>
</svg>
<p>LinkedIn</p>
</div>

<div class="platform-tile">
<svg viewBox="0 0 24 24">
<rect x="2" y="2" width="20" height="20" rx="6" fill="#000000"/>
<path d="M6 6l5.2 6.9L6 18h1.7l4.4-4.9 3.5 4.9H18l-5.5-7.3L18 6h-1.7l-4 4.5L9 6H6z" fill="white"/>
</svg>
<p>Twitter</p>
</div>

</div>

<a href="principal.php">
<button class="back">Back to Dashboard</button>
</a>

</div>

</div>

</div>

<script>
var imgs = <?php echo json_encode($images); ?>;
var cur = 0;

function showSlide(){
document.getElementById("mainImg").src = "uploads/" + imgs[cur].trim();

var tag = document.getElementById("countTag");
if(tag){
tag.innerHTML = (cur+1) + " / " + imgs.length;
}

var dots = document.querySelectorAll("#dots .dot");
for(var d=0; d<dots.length; d++){
dots[d].className = "dot" + (d===cur ? " active" : "");
}
}

function slide(step){
if(imgs.length < 2){ return; }
cur = (cur + step + imgs.length) % imgs.length;
showSlide();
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
if(Math.abs(diff) > 40){ slide(diff < 0 ? 1 : -1); }
startX = null;
});

box.addEventListener("mousedown", function(e){
startX = e.clientX;
});

box.addEventListener("mouseup", function(e){
if(startX === null){ return; }
var diff = e.clientX - startX;
if(Math.abs(diff) > 40){ slide(diff < 0 ? 1 : -1); }
startX = null;
});
</script>

</body>
</html>