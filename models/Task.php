<?php
/**
 * Task Model
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';

class Task {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function getAll($filters = []) {
        $where = ["t.deleted_at IS NULL"]; $params = [];
        $uid = getCurrentUserId();
        if (!isAdmin()) { $where[] = "(t.assigned_to=? OR t.created_by=?)"; $params[] = $uid; $params[] = $uid; }
        if (!empty($filters['status']))   { $where[] = "t.status=?";   $params[] = $filters['status']; }
        if (!empty($filters['priority'])) { $where[] = "t.priority=?"; $params[] = $filters['priority']; }
        if (!empty($filters['search']))   { $where[] = "t.title LIKE ?"; $params[] = '%'.$filters['search'].'%'; }
        $w = implode(' AND ',$where);
        $stmt = $this->db->prepare("
            SELECT t.*,
                   u1.first_name as assigned_first_name, u1.last_name as assigned_last_name,
                   u2.first_name as creator_first_name,  u2.last_name as creator_last_name
            FROM tasks t
            LEFT JOIN users u1 ON t.assigned_to=u1.id
            LEFT JOIN users u2 ON t.created_by=u2.id
            WHERE $w ORDER BY t.due_date ASC, t.priority DESC
        ");
        $stmt->execute($params); return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT t.*,
                   u1.first_name as assigned_first_name, u1.last_name as assigned_last_name,
                   u2.first_name as creator_first_name,  u2.last_name as creator_last_name
            FROM tasks t
            LEFT JOIN users u1 ON t.assigned_to=u1.id
            LEFT JOIN users u2 ON t.created_by=u2.id
            WHERE t.id=? AND t.deleted_at IS NULL
        ");
        $stmt->execute([$id]); return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO tasks (title,description,due_date,priority,status,related_type,related_id,assigned_to,created_by)
            VALUES (?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([$data['title'],$data['description']??null,$data['due_date']??null,$data['priority']??'medium',$data['status']??'pending',$data['related_type']??null,$data['related_id']??null,$data['assigned_to']??getCurrentUserId(),getCurrentUserId()]);
        $id = $this->db->lastInsertId();
        logAudit(getCurrentUserId(),'create','tasks',$id,null,$data);
        if (!empty($data['related_type']) && !empty($data['related_id'])) {
            logActivity($data['related_type'],$data['related_id'],'task_created',"Task created: {$data['title']}");
        }
        return $id;
    }

    public function update($id, $data) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("
            UPDATE tasks SET title=?,description=?,due_date=?,priority=?,status=?,related_type=?,related_id=?,assigned_to=? WHERE id=?
        ");
        $r = $stmt->execute([$data['title'],$data['description']??null,$data['due_date']??null,$data['priority']??'medium',$data['status']??'pending',$data['related_type']??null,$data['related_id']??null,$data['assigned_to']??$old['assigned_to'],$id]);
        if ($data['status'] == 'completed' && $old['status'] != 'completed') {
            $this->db->prepare("UPDATE tasks SET completed_at=NOW() WHERE id=?")->execute([$id]);
        }
        logAudit(getCurrentUserId(),'update','tasks',$id,$old,$data);
        return $r;
    }

    public function delete($id) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("UPDATE tasks SET deleted_at=NOW() WHERE id=?");
        $r = $stmt->execute([$id]);
        logAudit(getCurrentUserId(),'delete','tasks',$id,$old);
        return $r;
    }

    public function getUpcoming($limit = 10) {
        $uid = getCurrentUserId();
        $stmt = $this->db->prepare("
            SELECT t.*, u.first_name as assigned_first_name, u.last_name as assigned_last_name
            FROM tasks t LEFT JOIN users u ON t.assigned_to=u.id
            WHERE t.deleted_at IS NULL AND t.status NOT IN('completed','cancelled') AND t.assigned_to=?
            ORDER BY t.due_date ASC LIMIT ?
        ");
        $stmt->execute([$uid, $limit]); return $stmt->fetchAll();
    }

    public function getCount($filters = []) {
        $where = ["deleted_at IS NULL"]; $params = [];
        $uid = getCurrentUserId();
        if (!isAdmin()) { $where[] = "(assigned_to=? OR created_by=?)"; $params[]=$uid; $params[]=$uid; }
        $stmt = $this->db->prepare("SELECT COUNT(*) as cnt FROM tasks WHERE ".implode(' AND ',$where));
        $stmt->execute($params); $r = $stmt->fetch(); return $r['cnt'];
    }
}
