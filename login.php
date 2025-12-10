<?php
// login.php
session_start();
require 'db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare("SELECT id,username,password,is_admin FROM users WHERE username = ?");
    $stmt->bind_param('s',$u);
    $stmt->execute();
    $res = $stmt->get_result();
    if($row = $res->fetch_assoc()){
        if(password_verify($p, $row['password'])){
            $_SESSION['user'] = $row['username'];
            $_SESSION['is_admin'] = (int)$row['is_admin'];
            header("Location: dashboard.php");
            exit;
        }
    }
    header("Location: index.php?err=1");
}