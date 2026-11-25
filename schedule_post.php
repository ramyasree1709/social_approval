<?php
include "config.php";
session_start();

date_default_timezone_set("Asia/Kolkata");

$id = $_GET['id'];
$msg = "";
$error = "";

/* Get post details */

$sql = "SELECT * FROM posts WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$post = mysqli_fetch_assoc($result);

if(!$post){
    die("Post not found!");
}


/* When Schedule Post button is clicked */

if(isset($_POST['schedule'])){

    $scheduled_date = $_POST['scheduled_date'];
    $scheduled_time = $_POST['scheduled_time'];

    /* Combine date and time */

    $scheduled_datetime = $scheduled_date . " " . $scheduled_time;

    /* Current date and time */

    $current_datetime = date("Y-m-d H:i:s");

    /* Check selected date/time is in future */

    if(strtotime($scheduled_datetime) <= strtotime($current_datetime)){

        $error = "⚠ Please select a future date and time.";

    }else{

        /* Save scheduled post */

        $update = mysqli_query($conn,
        "UPDATE posts SET
        status='Accepted',
        scheduled_date='$scheduled_date',
        scheduled_time='$scheduled_time',
        scheduled_status='scheduled',
        published_at=NULL
        WHERE id='$id'");

        if($update){

            $msg = "✅ Post scheduled successfully!";

        }else{

            $error = "❌ Failed to schedule the post.";

        }
    }
}

$images = explode(",", $post['image']);
$first = trim($images[0]);
?>

<!DOCTYPE html>
<html>

<head>

<title>Schedule Post</title>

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

.panel{
width:92%;
max-width:820px;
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
margin-bottom:20px;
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
padding:12px 22px;
background:#fff;
color:#2f2b5a;
text-decoration:none;
border-radius:12px;
font-size:15px;
font-weight:600;
white-space:nowrap;
box-shadow:0 3px 10px rgba(0,0,0,0.2);
transition:transform 0.2s ease;
}

.back:hover{
transform:translateY(-2px);
}

/* ===== Messages ===== */

.success{
background:#dff6ea;
color:#157347;
padding:12px 16px;
border-radius:12px;
font-weight:600;
font-size:15px;
margin-bottom:14px;
}

.error{
background:#fde4e5;
color:#b3262b;
padding:12px 16px;
border-radius:12px;
font-weight:600;
font-size:15px;
margin-bottom:14px;
}

/* ===== White card ===== */

.schedule-card{
position:relative;
background:#fff;
width:100%;
padding:24px 24px 24px 36px;
border-radius:18px;
overflow:hidden;
box-shadow:0 6px 16px rgba(0,0,0,0.25);
display:flex;
gap:24px;
align-items:stretch;
}

.schedule-card::before{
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
height:190px;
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

.chips{
display:flex;
flex-wrap:wrap;
gap:8px;
}

.badge{
display:inline-block;
background:#fff1d6;
color:#a8741a;
font-size:13px;
font-weight:700;
padding:6px 13px;
border-radius:20px;
}

.badge.alt{
background:#ece9f7;
color:#3c3489;
}

/* Right: form */

.form-side{
flex:1;
min-width:0;
display:flex;
flex-direction:column;
text-align:left;
}

.label{
display:block;
font-size:13px;
font-weight:700;
letter-spacing:1.3px;
color:#9a8fc4;
text-transform:uppercase;
margin-bottom:8px;
}

.label.second{
margin-top:16px;
}

input[type="date"],
input[type="time"]{
width:100%;
padding:13px 14px;
border:1.5px solid #d9d4ee;
background:#f6f4fc;
color:#2f2b5a;
border-radius:12px;
font-size:17px;
font-family:'Segoe UI', Arial, sans-serif;
transition:border-color 0.2s ease, box-shadow 0.2s ease;
}

input[type="date"]:focus,
input[type="time"]:focus{
outline:none;
border-color:#f5a623;
box-shadow:0 0 0 3px rgba(245,166,35,0.2);
}

.preview{
margin-top:16px;
background:#fff1d6;
color:#7a5010;
border-radius:12px;
padding:12px 14px;
font-size:14px;
font-weight:600;
line-height:1.4;
}

.preview span{
display:block;
font-size:12px;
letter-spacing:1.2px;
text-transform:uppercase;
color:#a8741a;
margin-bottom:3px;
}

.schedule-btn{
width:100%;
padding:15px;
margin-top:auto;
background:#f5a623;
color:#2f2b5a;
border:none;
border-radius:12px;
cursor:pointer;
font-size:17px;
font-weight:700;
box-shadow:0 3px 8px rgba(0,0,0,0.2);
transition:transform 0.2s ease;
}

.form-gap{
height:18px;
}

.schedule-btn:hover{
transform:translateY(-2px);
}

@media(max-width:700px){
.panel{padding:20px;}
.panel h2{font-size:30px;}
.schedule-card{flex-direction:column;padding:20px 18px 20px 28px;}
}

</style>

</head>

<body>

<div class="panel">

<div class="panel-top">

<div>
<div class="page-label">APPROVAL MANAGEMENT</div>
<h2>Schedule Post</h2>
</div>

<a href="pending.php?id=<?php echo $id; ?>" class="back">
← Back to Post
</a>

</div>


<?php if($msg!=""){ ?>

<div class="success">

<?php echo $msg; ?>

</div>

<?php } ?>


<?php if($error!=""){ ?>

<div class="error">

<?php echo $error; ?>

</div>

<?php } ?>


<div class="schedule-card">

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
<div class="dept"><?php echo $post['department']; ?></div>
<p class="content-text"><?php echo $post['content']; ?></p>
</div>

<div class="chips">
<span class="badge">⏳ Awaiting Review</span>
<span class="badge alt">Images: <?php echo count($images); ?></span>
</div>

</div>


<form method="POST" class="form-side">


<label class="label">
Select Publishing Date
</label>

<input
type="date"
name="scheduled_date"
id="sdate"
required
min="<?php echo date('Y-m-d'); ?>"
>


<label class="label second">
Select Publishing Time
</label>

<input
type="time"
name="scheduled_time"
id="stime"
required
>


<div class="preview">
<span>Will be published on</span>
<div id="previewText">Select a date and time</div>
</div>

<div class="form-gap"></div>

<button
type="submit"
name="schedule"
class="schedule-btn">

Schedule Post

</button>

</form>

</div>

</div>

<script>
var sd = document.getElementById("sdate");
var st = document.getElementById("stime");
var pt = document.getElementById("previewText");

function updatePreview(){
if(sd.value && st.value){
var d = new Date(sd.value + "T" + st.value);
pt.innerHTML = d.toLocaleDateString("en-IN",{weekday:"short",day:"numeric",month:"short",year:"numeric"}) + " at " + d.toLocaleTimeString("en-IN",{hour:"numeric",minute:"2-digit"});
}else if(sd.value){
pt.innerHTML = "Now select a time";
}else{
pt.innerHTML = "Select a date and time";
}
}

sd.addEventListener("change", updatePreview);
st.addEventListener("input", updatePreview);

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