<!DOCTYPE html>
<html>
<head>
<title>Login</title>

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
background:#251b47;
}

.split-card{
width:960px;
max-width:94%;
display:flex;
background:#2c2158;
border:1px solid #40336e;
border-radius:24px;
overflow:hidden;
box-shadow:0 25px 60px rgba(0,0,0,0.45);
}

/* LEFT BRANDING PANEL */

.brand-panel{
width:42%;
background:linear-gradient(135deg,#352a5e,#251b47);
display:flex;
flex-direction:column;
align-items:center;
justify-content:center;
padding:55px 40px;
text-align:center;
}

.brand-icon{
width:84px;
height:84px;
border-radius:22px;
background:#6f5ce0;
display:flex;
align-items:center;
justify-content:center;
margin-bottom:24px;
box-shadow:0 10px 26px rgba(111,92,224,0.45);
}

.brand-icon svg{
width:40px;
height:40px;
fill:white;
}

.brand-panel h3{
color:white;
font-size:26px;
margin:0 0 14px;
font-weight:700;
}

.brand-panel p{
color:#b8aee0;
font-size:16px;
line-height:1.7;
margin:0;
}

/* RIGHT FORM PANEL */

.form-panel{
width:58%;
padding:65px 60px;
}

.icon-badge{
display:none;
}

h2{
color:white;
margin:0 0 8px;
font-size:34px;
font-weight:700;
}

.subtitle{
color:#b8aee0;
font-size:17px;
margin:0 0 38px;
}

label{
display:block;
color:#cfc6ec;
font-size:15px;
font-weight:600;
margin-bottom:9px;
}

input{
width:100%;
padding:17px 20px;
margin-bottom:22px;
background:#1c1438;
border:1px solid #3a2f63;
border-radius:12px;
color:white;
font-size:17px;
transition:border-color 0.2s ease, box-shadow 0.2s ease;
}

input::placeholder{
color:#8a7fc0;
}

input:focus{
outline:none;
border-color:#6f5ce0;
box-shadow:0 0 0 3px rgba(111,92,224,0.2);
}

button{
width:100%;
padding:18px;
background:#6f5ce0;
color:white;
border:none;
border-radius:12px;
font-weight:700;
font-size:19px;
cursor:pointer;
box-shadow:0 10px 24px rgba(111,92,224,0.4);
transition:transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
margin-top:8px;
}

button:hover{
background:#7e6ce8;
transform:translateY(-2px);
box-shadow:0 12px 28px rgba(111,92,224,0.5);
}

button:active{
transform:translateY(0);
}

a{
display:block;
text-align:center;
margin-top:24px;
text-decoration:none;
color:#9d90e8;
font-size:16px;
font-weight:600;
transition:color 0.2s ease;
}

a:hover{
color:#b6abf0;
}

/* Responsive: stack on small screens */
@media (max-width:700px){
.split-card{
flex-direction:column;
width:94%;
}
.brand-panel,.form-panel{
width:100%;
}
.form-panel{
padding:40px 30px;
}
}

</style>
</head>

<body>

<div class="split-card">

<div class="brand-panel">
<div class="brand-icon">
<svg viewBox="0 0 24 24"><path d="M12 1a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2h-1V6a5 5 0 0 0-5-5zm0 2a3 3 0 0 1 3 3v3H9V6a3 3 0 0 1 3-3zm0 10a2 2 0 0 1 1 3.7V19a1 1 0 0 1-2 0v-2.3A2 2 0 0 1 12 13z"/></svg>
</div>
<h3>Social Approval System</h3>
<p>Review, approve, and publish department posts across Instagram, Facebook, LinkedIn and Twitter — all in one place.</p>
</div>

<div class="form-panel">

<h2>Welcome Back</h2>
<div class="subtitle">Sign in to Social Approval System</div>

<form method="post" action="authenticate.php">

<label>Username</label>
<input type="text" name="username" placeholder="Enter your username" required>

<label>Password</label>
<input type="password" name="password" placeholder="Enter your password" required>

<button type="submit">Login</button>

</form>

<a href="forgot_password.php">Forgot Password?</a>

</div>

</div>

</body>
</html>