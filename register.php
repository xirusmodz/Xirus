<?php
// register.php
require 'db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if($u === '' || $p === ''){
        die('Username and password required');
    }
    $hash = password_hash($p, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO users (username,password) VALUES (?,?)");
    $stmt->bind_param('ss',$u,$hash);
    if($stmt->execute()){
        header("Location: index.php?registered=1");
    } else {
        die('Error: '.$mysqli->error);
    }
}
?>
<!-- simple HTML form -->
<form method="post">
  <input name="username" placeholder="Username" required>
  <input name="password" type="password" placeholder="Password" required>
  <button>Register</button>
</form>