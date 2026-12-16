<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';
require_once __DIR__ . '/../models/Company.php';
requireLogin(); header('Content-Type: application/json');
$action=$_GET['action']??'';
try {
    if($action==='delete'){
        requireAjaxMutation();
        $id=(int)($_GET['id']??0);
        if (!$id) throw new Exception('Invalid ID');
        $model = new Company();
        $record = $model->getById($id);
        $allowed = $record && canDeleteRecord($record['owner_id'], 'companies');
        if (!$allowed) {
            http_response_code(403);
            exit(json_encode(['success'=>false,'message'=>'Permission denied']));
        }
        $model->delete($id);
        echo json_encode(['success'=>true,'message'=>'Record deleted']);
    } else { throw new Exception('Invalid action'); }
} catch(Exception $e){ http_response_code(400); echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
