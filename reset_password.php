<?php
include "config.php";

if(!isset($_GET['email'])){
die("Invalid request");
}

$email=$_GET['email'];
$msg="";

if(isset($_POST['reset'])){

$new=$_POST['new_password'];
$confirm=$_POST['confirm_password'];

if($new!=$confirm){

$msg="Passwords do not match!";

}else{

mysqli_query($conn,
"UPDATE users
SET password='$new'
WHERE email='$email'");

echo "<script>
alert('Password updated!');
window.location='login.php';
</script>";
exit();
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>

<style>
body{
font-family:Arial;
background:linear-gradient(120deg,#84fab0,#8fd3f4);
}

.container{
width:380px;
margin:120px auto;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 0 20px rgba(0,0,0,0.3);
text-align:center;
}

input{
width:100%;
padding:12px;
margin:10px 0;
border-radius:6px;
border:1px solid #ccc;
}

button{
width:100%;
padding:12px;
background:#43cea2;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
font-size:16px;
}

.msg{
color:red;
margin-top:10px;
}
</style>
</head>

<body>

<div class="container">

<h2>Reset Password</h2>

<form method="post">

<input type="password"
name="new_password"
placeholder="New Password" required>

<input type="password"
name="confirm_password"
placeholder="Confirm Password" required>

<button name="reset">
Update Password
</button>

</form>

<div class="msg">
<?php echo $msg; ?>
</div>

</div>

</body>
</html>
