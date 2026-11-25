<?php
include "config.php";
session_start();

$msg="";

// PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


if(isset($_POST['upload'])){

$content=$_POST['content'];
$department=$_SESSION['department'];

$images=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

$stored=[];
$error=false;

for($i=0;$i<count($images);$i++){

if($images[$i]!=""){

$info=getimagesize($tmp[$i]);

if(!$info){
$msg="⚠ Invalid image file!";
$error=true;
break;
}

$filename = time()."_" . $i . ".jpg";
$destination = "uploads/".$filename;

// Create image from file
$source = null;

switch($info['mime']){
    case 'image/jpeg':
        $source = imagecreatefromjpeg($tmp[$i]);
        break;
    case 'image/png':
        $source = imagecreatefrompng($tmp[$i]);
        break;
    case 'image/gif':
        $source = imagecreatefromgif($tmp[$i]);
        break;
    default:
        $msg="⚠ Unsupported image format!";
        $error=true;
        break 2;
}

// Create blank 1080x1080 image
$resized = imagecreatetruecolor(1080,1080);

// Resize original into 1080x1080
imagecopyresampled(
    $resized,
    $source,
    0,0,0,0,
    1080,1080,
    $info[0],
    $info[1]
);

// Save resized image
imagejpeg($resized,$destination,100);

// Free memory
imagedestroy($source);
imagedestroy($resized);

$stored[] = $filename;
}
}

if(!$error && count($stored)>0){

$image_string=implode(",",$stored);

$result=mysqli_query($conn,
"INSERT INTO posts(image,content,department,status)
VALUES('$image_string','$content','$department','pending')");


/* =====================================================
   EMAIL NOTIFICATION TO PRINCIPAL
   ===================================================== */

if($result){

    $mail = new PHPMailer(true);

    try {

        // Gmail SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // USE YOUR EXISTING GMAIL DETAILS
        $mail->Username = 'mverappa1975@gmail.com';
        $mail->Password = 'qfvcfcycpcekgntg';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;


        // Sender
        $mail->setFrom(
            'mverappa1975@gmail.com',
            'Social Media Approval System'
        );


        // Principal email
        $mail->addAddress(
            'mverappa1975@gmail.com',
            'Principal'
        );


        // Email format
        $mail->isHTML(true);


        // Subject
        $mail->Subject =
            "New Social Media Post - ".$department." Department";


        // Email body
        $mail->Body = "

        <div style='
            font-family:Arial;
            padding:20px;
        '>

            <h2 style='
                color:#8458B3;
            '>
                New Social Media Post
            </h2>

            <p>
                Dear Principal,
            </p>

            <p>
                A new social media post has been submitted
                by the
                <strong>
                    ".$department." Department
                </strong>.
            </p>

            <p>
                <strong>Status:</strong>
                Pending
            </p>

            <p>
                <strong>Post Content:</strong>
            </p>

            <div style='
                background:#f5f5f5;
                padding:15px;
                border-radius:8px;
            '>
                ".$content."
            </div>

            <br>

            <p>
                Please login to the
                <strong>
                    Social Media Approval System
                </strong>
                to review the post.
            </p>

            <p>
                Thank you.
            </p>

            <p>
                <strong>
                    Social Media Approval System
                </strong>
            </p>

        </div>

        ";


        // Send email
        $mail->send();


        $msg="✅ Post uploaded successfully! Notification sent to Principal.";

    }
    catch(Exception $e){

        // Post is already saved successfully.
        // Only email failed.
        $msg="✅ Post uploaded successfully! ⚠ Email notification could not be sent.";

    }

}
else{

    $msg="⚠ Post upload failed!";

}

}
}

// Message colour (green for success, red for warnings)
$msgClass = (strpos($msg,"✅") !== false) ? "ok" : "warn";
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Post</title>

<style>

*{
box-sizing:border-box;
}

body{
margin:0;
font-family:'Segoe UI', Arial, sans-serif;
background:#0a0e1a;
text-align:center;
min-height:100vh;
padding:60px 0 50px;
}

/* ==========================================
   MAIN DARK PANEL
   ========================================== */

.panel{
width:92%;
max-width:860px;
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
margin-bottom:22px;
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
   MESSAGE
   ========================================== */

.msg{
padding:13px 18px;
border-radius:12px;
font-weight:600;
font-size:16px;
margin:0 0 16px;
}

.msg.ok{
background:#dff6ea;
color:#157347;
}

.msg.warn{
background:#fde4e5;
color:#b3262b;
}

/* ==========================================
   WHITE CARD
   ========================================== */

.box{
position:relative;
background:#fff;
padding:26px 26px 26px 38px;
border-radius:18px;
overflow:hidden;
box-shadow:0 6px 16px rgba(0,0,0,0.25);
}

.box::before{
content:"";
position:absolute;
left:0;
top:0;
bottom:0;
width:9px;
background:#f5a623;
}

form{
display:flex;
gap:24px;
align-items:stretch;
margin:0;
}

.col{
flex:1;
min-width:0;
display:flex;
flex-direction:column;
}

.field-label{
font-size:13px;
font-weight:700;
letter-spacing:1.4px;
color:#9a8fc4;
text-transform:uppercase;
margin-bottom:10px;
}

/* ==========================================
   IMAGE PICKER
   ========================================== */

.dropzone{
position:relative;
flex:1;
min-height:260px;
background:#f6f4fc;
border:2px dashed #cfc6ec;
border-radius:16px;
display:flex;
flex-direction:column;
align-items:center;
justify-content:center;
gap:6px;
padding:16px;
overflow:hidden;
transition:border-color 0.2s ease, background 0.2s ease;
}

.dropzone:hover{
border-color:#f5a623;
background:#fff8ea;
}

.dropzone input{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
opacity:0;
cursor:pointer;
margin:0;
padding:0;
}

.dz-icon{
font-size:40px;
}

.dz-title{
font-size:19px;
font-weight:700;
color:#2f2b5a;
}

.dz-sub{
font-size:14px;
color:#8a84b0;
}

.previews{
display:none;
width:100%;
grid-template-columns:repeat(3,1fr);
gap:8px;
}

.previews img{
width:100%;
aspect-ratio:1/1;
object-fit:cover;
border-radius:10px;
background:#fff1d6;
}

.sel-count{
display:none;
margin-top:8px;
align-self:flex-start;
background:#fff1d6;
color:#a8741a;
font-size:14px;
font-weight:700;
padding:6px 14px;
border-radius:20px;
}

/* ==========================================
   TEXTAREA + BUTTON
   ========================================== */

textarea{
flex:1;
width:100%;
min-height:200px;
padding:16px;
font-size:17px;
font-family:inherit;
color:#2f2b5a;
background:#f6f4fc;
border-radius:14px;
border:1.5px solid #d9d4ee;
resize:vertical;
transition:border-color 0.2s ease, box-shadow 0.2s ease;
}

textarea::placeholder{
color:#9a8fc4;
}

textarea:focus{
outline:none;
border-color:#f5a623;
box-shadow:0 0 0 3px rgba(245,166,35,0.2);
}

button{
width:100%;
padding:16px;
margin-top:16px;
background:#f5a623;
color:#2f2b5a;
border:none;
border-radius:12px;
cursor:pointer;
font-size:18px;
font-weight:700;
box-shadow:0 3px 8px rgba(0,0,0,0.2);
transition:transform 0.2s ease;
}

button:hover{
transform:translateY(-2px);
}

button:active{
transform:translateY(0);
}

@media(max-width:700px){
.panel{padding:20px;}
.panel h2{font-size:30px;}
.panel-top{flex-direction:column;align-items:flex-start;}
.box{padding:20px 18px 20px 28px;}
form{flex-direction:column;}
}

</style>
</head>

<body>

<div class="panel">

<div class="panel-top">

<div>
<div class="page-label">POST MANAGEMENT</div>
<h2>Upload New Post</h2>
</div>

<a href="hod_dashboard.php" class="back">Back to Dashboard</a>

</div>

<?php if($msg!=""){ ?>
<p class="msg <?php echo $msgClass; ?>"><?php echo $msg; ?></p>
<?php } ?>

<div class="box">

<form method="POST" enctype="multipart/form-data">

<div class="col">

<div class="field-label">Images</div>

<div class="dropzone">

<input type="file" name="image[]" id="imgInput" accept="image/*" multiple required>

<div id="dzText">
<div class="dz-icon" style="text-align:center;">📷</div>
<div class="dz-title" style="text-align:center;">Choose images</div>
<div class="dz-sub" style="text-align:center;">Click here to select one or more</div>
</div>

<div class="previews" id="previews"></div>

</div>

<span class="sel-count" id="selCount"></span>

</div>


<div class="col">

<div class="field-label">Content</div>

<textarea name="content"
placeholder="Enter content..."
required></textarea>

<button name="upload">Upload</button>

</div>

</form>

</div>

</div>

<script>
var input = document.getElementById("imgInput");
var previews = document.getElementById("previews");
var dzText = document.getElementById("dzText");
var selCount = document.getElementById("selCount");

input.addEventListener("change", function(){

previews.innerHTML = "";

if(input.files.length === 0){
previews.style.display = "none";
selCount.style.display = "none";
dzText.style.display = "block";
return;
}

for(var n=0; n<input.files.length; n++){
var im = document.createElement("img");
im.src = URL.createObjectURL(input.files[n]);
previews.appendChild(im);
}

dzText.style.display = "none";
previews.style.display = "grid";
selCount.style.display = "inline-block";
selCount.innerHTML = "📷 " + input.files.length + (input.files.length === 1 ? " image selected" : " images selected");

});
</script>

</body>
</html>