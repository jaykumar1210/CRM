<?php
/**
 * Contact Model
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';

class Contact {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function getAll($filters = []) {
        $where = ["c.deleted_at IS NULL"]; $params = [];
        $where[] = "(" . getRecordFilterSQL('contacts','c') . ")";
        if (!empty($filters['search'])) {
            $where[] = "(c.first_name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)";
            $s = '%'.$filters['search'].'%';
            $params = array_merge($params,[$s,$s,$s,$s]);
        }
        if (!empty($filters['company_id'])) { $where[] = "c.company_id=?"; $params[] = $filters['company_id']; }
        $w = implode(' AND ',$where);
        $stmt = $this->db->prepare("
            SELECT c.*, comp.name as company_name,
                   u.first_name as owner_first_name, u.last_name as owner_last_name
            FROM contacts c
            LEFT JOIN companies comp ON c.company_id=comp.id
            LEFT JOIN users u ON c.owner_id=u.id
            WHERE $w ORDER BY c.created_at DESC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, comp.name as company_name,
                   u.first_name as owner_first_name, u.last_name as owner_last_name
            FROM contacts c
            LEFT JOIN companies comp ON c.company_id=comp.id
            LEFT JOIN users u ON c.owner_id=u.id
            WHERE c.id=? AND c.deleted_at IS NULL
        ");
        $stmt->execute([$id]); return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO contacts (first_name,last_name,email,phone,mobile,position,company_id,address,city,state,zip,country,notes,owner_id,created_by)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([$data['first_name'],$data['last_name'],$data['email']??null,$data['phone']??null,$data['mobile']??null,$data['position']??null,$data['company_id']??null,$data['address']??null,$data['city']??null,$data['state']??null,$data['zip']??null,$data['country']??null,$data['notes']??null,$data['owner_id']??getCurrentUserId(),getCurrentUserId()]);
        $id = $this->db->lastInsertId();
        logAudit(getCurrentUserId(),'create','contacts',$id,null,$data);
        logActivity('contact',$id,'created','Contact created');
        return $id;
    }

    public function update($id, $data) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("
            UPDATE contacts SET first_name=?,last_name=?,email=?,phone=?,mobile=?,position=?,company_id=?,address=?,city=?,state=?,zip=?,country=?,notes=?,owner_id=? WHERE id=?
        ");
        $r = $stmt->execute([$data['first_name'],$data['last_name'],$data['email']??null,$data['phone']??null,$data['mobile']??null,$data['position']??null,$data['company_id']??null,$data['address']??null,$data['city']??null,$data['state']??null,$data['zip']??null,$data['country']??null,$data['notes']??null,$data['owner_id']??$old['owner_id'],$id]);
        logAudit(getCurrentUserId(),'update','contacts',$id,$old,$data);
        logActivity('contact',$id,'updated','Contact updated');
        return $r;
    }

    public function delete($id) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("UPDATE contacts SET deleted_at=NOW() WHERE id=?");
        $r = $stmt->execute([$id]);
        logAudit(getCurrentUserId(),'delete','contacts',$id,$old);
        logActivity('contact',$id,'deleted','Contact deleted');
        return $r;
    }

    public function getCount($filters = []) {
        $where = ["deleted_at IS NULL","(".getRecordFilterSQL('contacts').")"]; $params = [];
        if (!empty($filters['search'])) {
            $where[] = "(first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $s = '%'.$filters['search'].'%'; $params=[$s,$s,$s];
        }
        $stmt = $this->db->prepare("SELECT COUNT(*) as cnt FROM contacts WHERE ".implode(' AND ',$where));
        $stmt->execute($params); $r = $stmt->fetch(); return $r['cnt'];
    }
}
