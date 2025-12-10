<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit; }
$id = (int)($_GET['id'] ?? 0);
if($id>0){
    $stmt = $mysqli->prepare("DELETE FROM keys_tbl WHERE id = ?");
    $stmt->bind_param('i',$id);
    $stmt->execute();
}
header("Location: dashboard.php");