<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';
require_once __DIR__ . '/../models/User.php';
requireLogin(); requirePermission('manage_users'); header('Content-Type: application/json');
$action=$_GET['action']??''; $model=new User();
try {
    if($action==='delete'){
        requireAjaxMutation();
        $id=(int)($_GET['id']??0);
        if(!$id||$id==getCurrentUserId()) throw new Exception('Cannot delete this user');
        $model->delete($id);
        echo json_encode(['success'=>true,'message'=>'User deleted']);
    } else { throw new Exception('Invalid action'); }
} catch(Exception $e){ http_response_code(400); echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
