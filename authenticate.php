<?php
session_start();
include "config.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users 
        WHERE username='$username' 
        AND password='$password'";

$result = mysqli_query($conn, $sql);

if($result && mysqli_num_rows($result) == 1){

    $row = mysqli_fetch_assoc($result);

    $_SESSION['username'] = $row['username'];
    $_SESSION['department'] = $row['department'];

    // redirect based on role
    if($row['username'] == "principal"){
        header("Location: principal.php");
    } else {
        header("Location: hod_dashboard.php");
    }

    exit();

} else {
    echo "Invalid login!";
}
?>
