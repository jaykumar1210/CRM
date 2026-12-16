<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';
require_once __DIR__ . '/../models/Contact.php';
requireLogin(); header('Content-Type: application/json');
$action=$_GET['action']??''; $model=new Contact();
try {
    switch($action){
        case 'delete':
            requireAjaxMutation();
            $id=(int)($_GET['id']??0); if(!$id) throw new Exception('Invalid ID');
            $r=$model->getById($id);
            if(!$r||!canDeleteRecord($r['owner_id'],'contacts')) throw new Exception('Permission denied');
            $model->delete($id);
            echo json_encode(['success'=>true,'message'=>'Contact deleted']);
            break;
        case 'search':
            $contacts=$model->getAll(['search'=>$_GET['q']??'']);
            echo json_encode(['success'=>true,'contacts'=>$contacts]);
            break;
        default: throw new Exception('Invalid action');
    }
} catch(Exception $e){ http_response_code(400); echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
