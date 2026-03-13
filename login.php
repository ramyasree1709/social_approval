<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

body {
    margin:0;
    font-family: Arial;
    
    /* Blue gradient background */
    background: linear-gradient(135deg, #718fc7, #7799d5);
    
    /* geometric pattern effect */
    background-attachment: fixed;
}

/* floating square shapes */
body::before,
body::after {
    content:"";
    position: fixed;
    width: 150px;
    height: 150px;
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 25px;
    transform: rotate(45deg);
}

body::before {
    top: 10%;
    right: 10%;
}

body::after {
    bottom: 15%;
    left: 8%;
}

.container {
    width: 450px;
    height: 300px;
    margin: 120px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    text-align: center;
}

h2 {
    color: #333;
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
    background: #2a5298;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background: #1e3c72;
}

a {
    display:block;
    margin-top:10px;
    text-decoration:none;
    color:#2a5298;
}

</style>
</head>

<body>

<div class="container">

<h2>Login</h2>

<form method="post" action="authenticate.php">

<input type="text" name="username" placeholder="Username" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<button type="submit">Login</button><br>

<a href="forgot_password.php">Forgot Password?</a>

</form>

</div>

</body>
</html>
