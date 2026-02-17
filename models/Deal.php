<?php
/**
 * Deal Model
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';

class Deal {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function getAll($filters = []) {
        $where = ["d.deleted_at IS NULL"]; $params = [];
        $where[] = "(".getRecordFilterSQL('deals','d').")";
        if (!empty($filters['search'])) {
            $where[] = "(d.title LIKE ? OR d.description LIKE ?)";
            $s = '%'.$filters['search'].'%'; $params = array_merge($params,[$s,$s]);
        }
        if (!empty($filters['stage'])) { $where[] = "d.stage=?"; $params[] = $filters['stage']; }
        $w = implode(' AND ',$where);
        $stmt = $this->db->prepare("
            SELECT d.*, c.first_name as contact_first_name, c.last_name as contact_last_name,
                   comp.name as company_name, u.first_name as owner_first_name, u.last_name as owner_last_name
            FROM deals d
            LEFT JOIN contacts c ON d.contact_id=c.id
            LEFT JOIN companies comp ON d.company_id=comp.id
            LEFT JOIN users u ON d.owner_id=u.id
            WHERE $w ORDER BY d.created_at DESC
        ");
        $stmt->execute($params); return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT d.*, c.first_name as contact_first_name, c.last_name as contact_last_name,
                   comp.name as company_name, u.first_name as owner_first_name, u.last_name as owner_last_name
            FROM deals d
            LEFT JOIN contacts c ON d.contact_id=c.id
            LEFT JOIN companies comp ON d.company_id=comp.id
            LEFT JOIN users u ON d.owner_id=u.id
            WHERE d.id=? AND d.deleted_at IS NULL
        ");
        $stmt->execute([$id]); return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO deals (title,amount,stage,probability,expected_close_date,contact_id,company_id,description,notes,owner_id,created_by)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([$data['title'],$data['amount']??0,$data['stage']??'lead',$data['probability']??0,$data['expected_close_date']??null,$data['contact_id']??null,$data['company_id']??null,$data['description']??null,$data['notes']??null,$data['owner_id']??getCurrentUserId(),getCurrentUserId()]);
        $id = $this->db->lastInsertId();
        logAudit(getCurrentUserId(),'create','deals',$id,null,$data);
        logActivity('deal',$id,'created','Deal created');
        return $id;
    }

    public function update($id, $data) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("
            UPDATE deals SET title=?,amount=?,stage=?,probability=?,expected_close_date=?,contact_id=?,company_id=?,description=?,notes=?,owner_id=? WHERE id=?
        ");
        $r = $stmt->execute([$data['title'],$data['amount']??0,$data['stage']??'lead',$data['probability']??0,$data['expected_close_date']??null,$data['contact_id']??null,$data['company_id']??null,$data['description']??null,$data['notes']??null,$data['owner_id']??$old['owner_id'],$id]);
        if ($old['stage'] != $data['stage']) {
            logActivity('deal',$id,'stage_changed',"Stage changed from {$old['stage']} to {$data['stage']}");
        }
        logAudit(getCurrentUserId(),'update','deals',$id,$old,$data);
        logActivity('deal',$id,'updated','Deal updated');
        return $r;
    }

    public function delete($id) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("UPDATE deals SET deleted_at=NOW() WHERE id=?");
        $r = $stmt->execute([$id]);
        logAudit(getCurrentUserId(),'delete','deals',$id,$old);
        return $r;
    }

    public function getStats() {
        $f = getRecordFilterSQL('deals');
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total_deals,
                   SUM(CASE WHEN stage='won' THEN amount ELSE 0 END) as won_amount,
                   SUM(CASE WHEN stage IN('lead','qualified','proposal','negotiation') THEN amount ELSE 0 END) as pipeline_amount,
                   COUNT(CASE WHEN stage='won' THEN 1 END) as won_count,
                   COUNT(CASE WHEN stage IN('lead','qualified','proposal','negotiation') THEN 1 END) as pipeline_count
            FROM deals WHERE deleted_at IS NULL AND ($f)
        ");
        $stmt->execute(); return $stmt->fetch();
    }
}
