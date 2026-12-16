<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';
requireLogin(); header('Content-Type: application/json');
$action=$_GET['action']??''; $db=Database::getInstance()->getConnection();
try {
    switch($action){
        case 'create':
            requireAjaxMutation();
            $data=json_decode(file_get_contents('php://input'),true);
            $content=trim($data['content']??''); $type=$data['related_type']??''; $rid=(int)($data['related_id']??0);
            requireRelatedAccess($type, $rid, true);
            if(empty($content)) throw new Exception('Note content required');
            $stmt=$db->prepare("INSERT INTO notes (content,related_type,related_id,created_by) VALUES (?,?,?,?)");
            $stmt->execute([$content,$type,$rid,getCurrentUserId()]);
            logActivity($type,$rid,'note_added','Note added');
            echo json_encode(['success'=>true,'message'=>'Note added']);
            break;
        case 'list':
            $type=$_GET['type']??''; $rid=(int)($_GET['id']??0);
            requireRelatedAccess($type, $rid);
            $stmt=$db->prepare("SELECT n.*,CONCAT(u.first_name,' ',u.last_name) as created_by_name FROM notes n LEFT JOIN users u ON n.created_by=u.id WHERE n.related_type=? AND n.related_id=? AND n.deleted_at IS NULL ORDER BY n.created_at DESC");
            $stmt->execute([$type,$rid]);
            echo json_encode(['success'=>true,'notes'=>$stmt->fetchAll()]);
            break;
        default: throw new Exception('Invalid action');
    }
} catch(Exception $e){ http_response_code(400); echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }
