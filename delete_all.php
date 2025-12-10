<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user']) || !$_SESSION['is_admin']){ http_response_code(403); exit('Admin only'); }
$mysqli->query("TRUNCATE TABLE keys_tbl");
header("Location: dashboard.php");