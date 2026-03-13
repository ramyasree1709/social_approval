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

body {
    margin: 0;
    font-family: Arial;

    /* Creative purple gradient background */
    background: linear-gradient(135deg, #e9e6f7, #d8d2f0);
    height: 100vh;
}

/* DO NOT CHANGE YOUR BOX MODEL */

.container {
    width: 380px;
    margin: 120px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    text-align: center;
}

input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 12px;
    background: #ff7e5f;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 10px;
}

.back {
    background: gray;
}

.msg {
    color: red;
    margin-top: 10px;
}

</style>

</head>

<body>

<div class="container">

<h2>Forgot Password</h2>

<form method="post">

<input type="email" name="email"
placeholder="Enter Mail ID" required>

<button name="send">Reset Link</button>

<a href="login.php">
<button type="button" class="back">Back</button>
</a>

</form>

<div class="msg">
<?php echo $message; ?>
</div>

</div>

</body>
</html>
