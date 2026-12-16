<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/permissions.php';
requireLogin(); header('Content-Type: application/json');
$type=$_GET['type']??''; $id=(int)($_GET['id']??0);
try {
    if(empty($type)||!$id) throw new Exception('Invalid parameters');
    requireRelatedAccess($type, $id);
    $model=new AuditLog();
    echo json_encode(['success'=>true,'timeline'=>$model->getTimeline($type,$id)]);
} catch(Exception $e){ http_response_code(400); echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
