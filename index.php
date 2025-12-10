<!DOCTYPE html>
<html>
<head>
<title>SAURABH X MOD PANEL</title>
<style>
body{
    background:#000;
    font-family:Arial;
    color:#0f0;
    text-align:center;
    padding-top:60px;
}
.box{
    width:350px;
    margin:auto;
    padding:25px;
    border-radius:20px;
    background:rgba(0,255,0,0.05);
    box-shadow:0 0 25px #00ff00;
}
input{
    width:90%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:10px;
    background:#111;
    color:#0f0;
}
button{
    width:90%;
    padding:12px;
    border:none;
    background:linear-gradient(90deg,#00ffaa,#00ff44);
    color:#000;
    border-radius:10px;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
}
a{color:#0f0;text-decoration:none}
.logo{
    width:110px;
    height:110px;
    border-radius:100px;
    box-shadow:0 0 20px #0f0;
}
</style>
</head>
<body>

<div class="box">
    <img src="logo.png" class="logo">
    <h2>SAURABHXMOD PANEL</h2>

    <form method="POST" action="login.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>LOGIN</button>
    </form>

    <br>
    <a href="register.php">Create new account? Register</a>
</div>

</body>
</html>