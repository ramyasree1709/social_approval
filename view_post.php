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

body{
font-family:Arial;
background:#f2f2f2;
text-align:center;
margin:0;
}

.container{
margin-top:40px;
}

#viewer img{
width:400px;
height:400px;
object-fit:cover;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

button{
margin:10px;
padding:10px 20px;
background:#8458B3;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

button:hover{
opacity:0.85;
}

.content{
margin-top:20px;
font-size:18px;
}

.back{
display:inline-block;
margin-top:20px;
padding:10px 20px;
background:gray;
color:white;
text-decoration:none;
border-radius:8px;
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

<h2>View Post</h2>

<div id="viewer">
<img id="mainImg" src="uploads/<?php echo trim($images[0]); ?>">
</div>

<?php if(count($images) > 1){ ?>
<button onclick="prev()">⬅</button>
<button onclick="next()">➡</button>
<?php } ?>

<p><b>Content:</b>
<?php echo $post['content']; ?>
</p>

<a href="update_status.php?id=<?php echo $id; ?>&status=Accepted">
<button class="accept">Accepted</button>
</a>

<a href="reject_reason.php?id=<?php echo $id; ?>">
<button class="reject">Rejected</button>
</a>

<br>

<a href="pending.php">
<button class="back">Back</button>
</a>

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





</div>

</body>
</html>
