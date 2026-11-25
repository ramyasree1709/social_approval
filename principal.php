<?php
include "config.php";

session_start();

if(!isset($_SESSION['username'])){
header("Location: login.php");
}

// Pending notification count
$notification_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM posts WHERE status='pending'"
);

$notification_data = mysqli_fetch_assoc($notification_query);

$pending_count = $notification_data['total'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Principal Dashboard</title>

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
padding:60px 0 60px;
}

/* ==========================================
   MAIN DARK PANEL
   ========================================== */

.panel{
width:92%;
max-width:1100px;
margin:0 auto;
background:#2f2b5a;
border-radius:30px;
padding:48px;
box-shadow:0 14px 36px rgba(0,0,0,0.4);
text-align:left;
}

.panel-top{
display:flex;
justify-content:space-between;
align-items:flex-start;
gap:16px;
margin-bottom:38px;
}

.page-label{
font-size:19px;
font-weight:700;
letter-spacing:3.5px;
color:#f5a623;
margin-bottom:12px;
}

.panel h2{
margin:0;
font-size:56px;
font-weight:700;
color:#fff;
}

.sub{
margin:12px 0 0;
font-size:21px;
color:#c9c4ea;
}

.top-actions{
display:flex;
align-items:center;
gap:18px;
}

/* ==========================================
   NOTIFICATION BELL
   ========================================== */

.notification{
position:relative;
width:58px;
height:58px;
background:#fff;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
box-shadow:0 3px 10px rgba(0,0,0,0.25);
cursor:pointer;
transition:transform 0.2s ease;
}

.notification:hover{
transform:translateY(-2px);
}

.notification svg{
width:30px;
height:30px;
fill:#2f2b5a;
}

.notification-count{
position:absolute;
top:-6px;
right:-6px;
background:#e5484d;
color:#fff;
min-width:28px;
height:28px;
padding:0 6px;
border-radius:14px;
display:flex;
align-items:center;
justify-content:center;
font-size:15px;
font-weight:bold;
border:3px solid #2f2b5a;
}

/* ==========================================
   LOGOUT
   ========================================== */

.logout{
display:inline-block;
padding:17px 32px;
background:#fff;
color:#2f2b5a;
text-decoration:none;
border:none;
border-radius:14px;
font-size:19px;
font-weight:600;
white-space:nowrap;
cursor:pointer;
box-shadow:0 3px 10px rgba(0,0,0,0.2);
transition:transform 0.2s ease;
}

.logout:hover{
transform:translateY(-2px);
}

/* ==========================================
   ACTION CARDS
   ========================================== */

.cards{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:28px;
}

.btn{
position:relative;
display:flex;
flex-direction:column;
gap:20px;
background:#fff;
border-radius:24px;
padding:38px 36px 38px 52px;
overflow:hidden;
text-decoration:none;
box-shadow:0 6px 16px rgba(0,0,0,0.25);
transition:transform 0.2s ease, box-shadow 0.2s ease;
}

.btn::before{
content:"";
position:absolute;
left:0;
top:0;
bottom:0;
width:12px;
background:#f5a623;
}

.btn:hover{
transform:translateY(-4px);
box-shadow:0 12px 24px rgba(0,0,0,0.35);
}

.btn:active{
transform:translateY(0);
}

.icon-box{
width:92px;
height:92px;
border-radius:22px;
background:#fff1d6;
display:flex;
align-items:center;
justify-content:center;
font-size:44px;
}

.btn-title{
font-size:34px;
font-weight:700;
color:#2f2b5a;
}

.btn-desc{
font-size:19px;
color:#6f6a96;
line-height:1.45;
margin-top:-8px;
}

.go{
margin-top:auto;
align-self:flex-start;
background:#fff1d6;
color:#a8741a;
font-size:18px;
font-weight:700;
padding:10px 22px;
border-radius:20px;
}

.view .go{
background:#ece9f7;
color:#3c3489;
}

@media(max-width:600px){
.panel{padding:22px;}
.panel h2{font-size:38px;}
.panel-top{flex-direction:column;}
.cards{grid-template-columns:1fr;}
.btn{padding:28px 24px 28px 36px;}
}

</style>

</head>


<body>

<div class="panel">

<div class="panel-top">

<div>
<div class="page-label">SOCIAL MEDIA APPROVAL SYSTEM</div>
<h2>Welcome Principal</h2>
<p class="sub">What would you like to do today?</p>
</div>

<div class="top-actions">

<!-- NOTIFICATION BELL -->

<a href="pending.php"
   class="notification"
   title="Pending Posts">

<svg viewBox="0 0 24 24">

<path d="
M12 24
C13.7 24 15 22.7 15 21
H9
C9 22.7 10.3 24 12 24

M20 17
C19 16 18 15 18 13
V9
C18 5.7 15.9 3.1 13 2.3
V1
C13 0.4 12.6 0 12 0
C11.4 0 11 0.4 11 1
V2.3
C8.1 3.1 6 5.7 6 9
V13
C6 15 5 16 4 17
C3.4 17.6 3 18.3 3 19
C3 19.6 3.4 20 4 20
H20
C20.6 20 21 19.6 21 19
C21 18.3 20.6 17.6 20 17
Z
"/>

</svg>

<span class="notification-count">
<?php echo $pending_count; ?>
</span>

</a>

<!-- LOGOUT -->

<a href="logout.php" class="logout">
Logout
</a>

</div>

</div>

<div class="cards">

<a href="pending.php" class="btn pending">
<div class="icon-box">⏳</div>
<div class="btn-title">Pending List</div>
<div class="btn-desc">Review the posts waiting for your approval.</div>
<span class="go"><?php echo $pending_count; ?> pending →</span>
</a>

<a href="view_list.php" class="btn view">
<div class="icon-box">📋</div>
<div class="btn-title">View List</div>
<div class="btn-desc">Browse the list of submitted posts.</div>
<span class="go">Open →</span>
</a>

</div>

</div>

</body>

</html>