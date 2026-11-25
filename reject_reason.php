<?php
session_start();
include "config.php";

$id = $_GET['id'];

if(isset($_POST['submit'])){

$reason = $_POST['reason'];

mysqli_query($conn,
"UPDATE posts SET status='Rejected',
reject_reason='$reason'
WHERE id='$id'");

header("Location: pending.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reject Reason</title>

<style>

*{
box-sizing:border-box;
}

body{
font-family:'Segoe UI', Arial, sans-serif;
text-align:center;
margin:0;
min-height:100vh;
background:#0a0e1a;
padding:60px 0 60px;
}

/* ===== Main dark panel ===== */

.panel{
width:92%;
max-width:800px;
margin:0 auto;
background:#2f2b5a;
border-radius:24px;
padding:32px;
box-shadow:0 14px 36px rgba(0,0,0,0.4);
text-align:left;
}

.page-label{
font-size:15px;
font-weight:700;
letter-spacing:3px;
color:#f5a623;
margin-bottom:8px;
}

.panel h2{
margin:0 0 22px;
font-size:38px;
font-weight:700;
color:#fff;
}

/* ===== White form card ===== */

.form-card{
position:relative;
background:#fff;
width:100%;
padding:26px 26px 26px 38px;
border-radius:18px;
overflow:hidden;
box-shadow:0 6px 16px rgba(0,0,0,0.25);
}

.form-card::before{
content:"";
position:absolute;
left:0;
top:0;
bottom:0;
width:9px;
background:#f5a623;
}

.card-head{
display:flex;
justify-content:space-between;
align-items:center;
gap:12px;
margin-bottom:14px;
}

.field-label{
font-size:15px;
font-weight:700;
letter-spacing:1.5px;
color:#9a8fc4;
text-transform:uppercase;
}

.badge{
display:inline-block;
background:#fff1d6;
color:#a8741a;
font-size:15px;
font-weight:700;
padding:7px 15px;
border-radius:20px;
white-space:nowrap;
}

textarea{
width:100%;
height:180px;
padding:16px;
font-size:18px;
font-family:inherit;
color:#2f2b5a;
background:#f6f4fc;
border-radius:12px;
border:1.5px solid #d9d4ee;
resize:vertical;
display:block;
transition:border-color 0.2s ease, box-shadow 0.2s ease;
}

textarea::placeholder{
color:#9a8fc4;
}

textarea:focus{
outline:none;
border-color:#e5484d;
box-shadow:0 0 0 3px rgba(229,72,77,0.18);
}

.action-row{
display:flex;
gap:12px;
margin-top:18px;
}

.action-row a{
flex:1;
text-decoration:none;
display:block;
}

button{
width:100%;
padding:14px 20px;
font-size:17px;
font-weight:600;
border:none;
border-radius:12px;
cursor:pointer;
box-shadow:0 3px 8px rgba(0,0,0,0.2);
transition:transform 0.2s ease;
}

button:hover{
transform:translateY(-2px);
}

button:active{
transform:translateY(0);
}

.submit{
background:#e5484d;
color:white;
}

.back{
background:#2f2b5a;
color:white;
}

.action-row .submit{
flex:1;
}

@media(max-width:560px){
.panel{padding:20px;}
.panel h2{font-size:30px;}
.form-card{padding:24px 20px 24px 30px;}
textarea{height:160px;font-size:16px;}
.field-label,.badge{font-size:13px;}
.action-row{flex-direction:column;}
}

</style>
</head>

<body>

<div class="panel">

<div class="page-label">APPROVAL MANAGEMENT</div>
<h2>Reject Post</h2>

<div class="form-card">

<form method="post">

<div class="card-head">
<span class="field-label">Reason for rejection</span>
<span class="badge">⏳ Awaiting Review</span>
</div>

<textarea name="reason"
placeholder="Enter reason for rejection..."
required></textarea>

<div class="action-row">

<button class="submit"
name="submit">
Submit
</button>

<a href="pending.php">
<button type="button"
class="back">
Back
</button>
</a>

</div>

</form>

</div>

</div>

</body>
</html>