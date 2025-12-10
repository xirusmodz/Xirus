<?php
// api.php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');
// allow CORS if needed (optional)
// header('Access-Control-Allow-Origin: *');

$key = trim($_GET['key'] ?? '');
if($key === ''){
    echo json_encode(['success'=>false,'error'=>'missing_key']);
    exit;
}

$stmt = $mysqli->prepare("SELECT license_key, info, expires_at FROM keys_tbl WHERE license_key = ?");
$stmt->bind_param('s',$key);
$stmt->execute();
$res = $stmt->get_result();
if($row = $res->fetch_assoc()){
    $expires = $row['expires_at'];
    if($expires === null || $expires === ''){
        // never expire
        echo json_encode([
            'success'=>true,
            'valid'=>true,
            'info'=>$row['info'],
            'expires_at'=>null,
            'expires_in_seconds'=>null
        ]);
        exit;
    } else {
        $now = new DateTime('now', new DateTimeZone('UTC'));
        $exp = DateTime::createFromFormat('Y-m-d H:i:s', $expires, new DateTimeZone('UTC'));
        if(!$exp){
            echo json_encode(['success'=>false,'error'=>'bad_expiry_format']);
            exit;
        }
        $diff = $exp->getTimestamp() - $now->getTimestamp();
        if($diff > 0){
            echo json_encode([
                'success'=>true,
                'valid'=>true,
                'info'=>$row['info'],
                'expires_at'=>$expires,
                'expires_in_seconds'=>$diff
            ]);
            exit;
        } else {
            echo json_encode([
                'success'=>true,
                'valid'=>false,
                'reason'=>'expired',
                'expires_at'=>$expires
            ]);
            exit;
        }
    }
} else {
    echo json_encode(['success'=>true,'valid'=>false,'reason'=>'not_found']);
    exit;
}