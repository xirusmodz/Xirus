<?php
// gen.php
session_start();
require 'db.php';
if(!isset($_SESSION['user'])){ http_response_code(403); exit('Login required'); }

function rand_string($len=8){
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // avoiding confusing chars
    $s='';
    for($i=0;$i<$len;$i++) $s .= $chars[random_int(0, strlen($chars)-1)];
    return $s;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $prefix = trim($_POST['prefix'] ?? '');
    $days = max(0, (int)($_POST['days'] ?? 0));
    $hours = max(0, (int)($_POST['hours'] ?? 0));
    $minutes = max(0, (int)($_POST['minutes'] ?? 0));
    $info = trim($_POST['info'] ?? '');
    // build key
    $key = ($prefix !== '' ? strtoupper($prefix).'-' : '') . rand_string(6) . '-' . rand_string(4);
    // expiry
    $now = new DateTime('now', new DateTimeZone('UTC'));
    if($days==0 && $hours==0 && $minutes==0){
        $expires = null; // never expire (optional)
    } else {
        $now->modify("+{$days} days +{$hours} hours +{$minutes} minutes");
        $expires = $now->format('Y-m-d H:i:s');
    }
    $created_by = $_SESSION['user'];
    $stmt = $mysqli->prepare("INSERT INTO keys_tbl (license_key, info, created_by, expires_at) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss',$key,$info,$created_by,$expires);
    if($stmt->execute()){
        header("Location: dashboard.php?generated=1&k=".urlencode($key));
        exit;
    } else {
        die('DB error: '.$mysqli->error);
    }
}