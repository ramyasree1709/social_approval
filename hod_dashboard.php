<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>HOD Dashboard</title>

<style>

*{
box-sizing:border-box;
}

body{
margin:0;
font-family:'Segoe UI', Arial, sans-serif;
text-align:center;
background:#0a0e1a;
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

.logout{
display:inline-block;
padding:17px 32px;
background:#fff;
color:#2f2b5a;
text-decoration:none;
border-radius:14px;
font-size:19px;
font-weight:600;
white-space:nowrap;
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

.history .go{
background:#ece9f7;
color:#3c3489;
}

@media(max-width:600px){
.panel{padding:22px;}
.panel h2{font-size:38px;}
.btn{padding:28px 24px 28px 36px;}
.panel-top{flex-direction:column;}
.cards{grid-template-columns:1fr;}
}

</style>
</head>

<body>

<div class="panel">

<div class="panel-top">

<div>
<div class="page-label">SOCIAL MEDIA APPROVAL SYSTEM</div>
<h2>Welcome HOD</h2>
<p class="sub">What would you like to do today?</p>
</div>

<a href="logout.php" class="logout">Logout</a>

</div>

<div class="cards">

<a href="upload_post.php" class="btn upload">
<div class="icon-box">📤</div>
<div class="btn-title">Upload New Post</div>
<div class="btn-desc">Create a new post and send it for approval.</div>
<span class="go">Open →</span>
</a>

<a href="history.php" class="btn history">
<div class="icon-box">🕘</div>
<div class="btn-title">History</div>
<div class="btn-desc">See your earlier posts and their status.</div>
<span class="go">Open →</span>
</a>

</div>

</div>

</body>
</html>