<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';
requireLogin(); header('Content-Type: application/json');
$action=$_GET['action']??'';
try {
    if($action==='delete'){
        $id=(int)($_GET['id']??0); if(!$id) throw new Exception('Invalid ID');
        $db=Database::getInstance()->getConnection();
        $table='companies'; $singular=rtrim('companies','s');
        $stmt=$db->prepare("UPDATE {$table} SET deleted_at=NOW() WHERE id=?");
        $stmt->execute([$id]);
        logAudit(getCurrentUserId(),'delete',$table,$id);
        echo json_encode(['success'=>true,'message'=>ucfirst($singular).' deleted']);
    } else { throw new Exception('Invalid action'); }
} catch(Exception $e){ http_response_code(400); echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
