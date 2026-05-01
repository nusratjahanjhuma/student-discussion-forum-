<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../functions/helpers.php';

if(!verifyCsrfToken($_POST['csrf_token']??'')){echo json_encode(['success'=>false,'message'=>'Invalid token']);exit;}

$name=sanitize($_POST['name']??'');$lat=floatval($_POST['lat']??0);$lng=floatval($_POST['lng']??0);
if(empty($name)||$lat==0){echo json_encode(['success'=>false,'message'=>'Invalid data']);exit;}

$_SESSION['user_location']=['name'=>$name,'lat'=>$lat,'lng'=>$lng];
echo json_encode(['success'=>true]);
?>