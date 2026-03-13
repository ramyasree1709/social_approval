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
?>

<!DOCTYPE html>
<html>
<head>
<title>View Post</title>

<style>

body{
font-family:Arial;
background:linear-gradient(135deg, #c3cfe2, #c3cfe2);
text-align:center;
margin:0;
}

.container{
width:700px;
margin:60px auto;
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 0 15px gray;
}

/* image viewer */

.viewer{
position:relative;
display:inline-block;
}

.viewer img{
width:420px;
height:420px;
object-fit:cover;
border-radius:10px;
}

/* arrow buttons */

.arrow{
padding:10px 18px;
font-size:18px;
margin:10px;
border:none;
color:white;
border-radius:8px;
cursor:pointer;
background:#8458B3;
}

.back{
background: #e12bba;
}

</style>
</head>

<body>

<div class="container">

<h2><?php echo $post['content']; ?></h2>

<div class="viewer">
<img id="mainImg" src="uploads/<?php echo trim($images[0]); ?>">
</div>

<br>

<?php if(count($images) > 1){ ?>

<button class="arrow" onclick="prev()">⬅</button>
<button class="arrow" onclick="next()">➡</button>

<?php } ?>
<br><br>

<p>

<b>Status:</b>

<?php
if($post['status']=="Accepted"){
echo "<span style='color:green;font-weight:bold;'>Accepted</span>";
}
else if($post['status']=="Rejected"){
echo "<span style='color:red;font-weight:bold;'>Rejected</span><br>";

if(!empty($post['reject_reason'])){
echo "<br><b>Reason:</b> ".$post['reject_reason'];
}
}
else{
echo "<span style='color:orange;font-weight:bold;'>Pending</span>";
}
?>

</p>

<a href="history.php">
<button class="arrow back">Back</button>
</a>

</div>

<script>

var imgs = <?php echo json_encode($images); ?>;
var i = 0;

function next(){
i = (i+1) % imgs.length;
document.getElementById("mainImg").src = "uploads/" + imgs[i].trim();
}

function prev(){
i = (i-1+imgs.length) % imgs.length;
document.getElementById("mainImg").src = "uploads/" + imgs[i].trim();
}

</script>

</body>
</html>
