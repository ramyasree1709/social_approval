<?php
include "config.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$message = "";

if(isset($_POST['send'])){

$email = $_POST['email'];

$check = mysqli_query($conn,
"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check) == 0){

$message = "Wrong email id!";

}else{

$mail = new PHPMailer(true);

try{

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

$mail->Username = 'ramyamca1709@gmail.com';   // your gmail
$mail->Password = 'oymuntrcmngjmxdn';          // app password

$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('ramyamca1709@gmail.com','Password Reset');
$mail->addAddress($email);

$link = "http://localhost/social_approval/reset_password.php?email=$email";

$mail->isHTML(true);
$mail->Subject = 'Reset Password';
$mail->Body = "Click link to reset password:<br>
<a href='$link'>$link</a>";

$mail->send();

$message = "Reset link sent to email!";

}catch(Exception $e){

$message = "Mail error: " . $mail->ErrorInfo;
}

}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

<style>

*{
box-sizing:border-box;
}

body{
margin:0;
font-family:'Segoe UI', Arial, sans-serif;
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
background:#0a0e1a;
}

.card{
width:480px;
background:#131829;
border:1px solid #262c42;
border-radius:20px;
padding:55px 50px;
box-shadow:0 20px 50px rgba(0,0,0,0.5);
text-align:center;
}

.icon-badge{
display:flex;
justify-content:center;
margin-bottom:24px;
}

.icon-badge-inner{
width:72px;
height:72px;
border-radius:18px;
background:linear-gradient(135deg,#8458B3,#647DEE);
display:flex;
align-items:center;
justify-content:center;
box-shadow:0 8px 20px rgba(100,125,222,0.35);
}

.icon-badge-inner svg{
width:34px;
height:34px;
fill:white;
}

h2{
color:white;
margin:0 0 8px;
font-size:30px;
font-weight:700;
}

.subtitle{
color:#8d96b3;
font-size:16px;
margin:0 0 30px;
}

input{
width:100%;
padding:16px 18px;
margin-bottom:22px;
background:#0f1424;
border:1px solid #2a3150;
border-radius:10px;
color:white;
font-size:17px;
transition:border-color 0.2s ease, box-shadow 0.2s ease;
}

input::placeholder{
color:#565f80;
}

input:focus{
outline:none;
border-color:#647DEE;
box-shadow:0 0 0 3px rgba(100,125,222,0.15);
}

button{
width:100%;
padding:17px;
font-weight:700;
font-size:18px;
border:none;
border-radius:10px;
cursor:pointer;
margin-top:8px;
box-shadow:0 8px 20px rgba(0,0,0,0.3);
transition:transform 0.2s ease, box-shadow 0.2s ease;
}

button:hover{
transform:translateY(-2px);
}

button:active{
transform:translateY(0);
}

.send{
background:linear-gradient(135deg,#8458B3,#647DEE);
color:white;
box-shadow:0 8px 20px rgba(100,125,222,0.3);
}

.back{
background:#1a2035;
color:#aeb6cf;
border:1px solid #2a3150;
}

.msg{
color:#ff6b6b;
margin-top:18px;
font-size:14px;
font-weight:600;
}

</style>

</head>

<body>

<div class="card">

<div class="icon-badge">
<div class="icon-badge-inner">
<svg viewBox="0 0 24 24"><path d="M12 1C8.1 1 5 4.1 5 8v4c0 1.9-1 2.9-2 4-.6.7-.3 1.9.7 2l17 2c1 .1 1.7-1.1 1.1-1.9-.9-1.2-1.8-2.2-1.8-4.1V8c0-3.9-3.1-7-7-7zm0 22c1.7 0 3-1.3 3-3h-6c0 1.7 1.3 3 3 3z"/></svg>
</div>
</div>

<h2>Forgot Password</h2>
<div class="subtitle">Enter your email to get a reset link</div>

<form method="post">

<input type="email" name="email"
placeholder="Enter Mail ID" required>

<button class="send" name="send">Reset Link</button>

</form>

<a href="login.php">
<button type="button" class="back">Back</button>
</a>

<?php if($message!=""){ ?>
<div class="msg"><?php echo $message; ?></div>
<?php } ?>

</div>

</body>
</html>