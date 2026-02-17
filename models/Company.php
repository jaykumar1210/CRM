<?php
/**
 * Company Model
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/permissions.php';

class Company {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function getAll($filters = []) {
        $where = ["c.deleted_at IS NULL"]; $params = [];
        $where[] = "(".getRecordFilterSQL('companies','c').")";
        if (!empty($filters['search'])) {
            $where[] = "(c.name LIKE ? OR c.email LIKE ? OR c.industry LIKE ?)";
            $s = '%'.$filters['search'].'%'; $params = array_merge($params,[$s,$s,$s]);
        }
        $w = implode(' AND ',$where);
        $stmt = $this->db->prepare("
            SELECT c.*, u.first_name as owner_first_name, u.last_name as owner_last_name,
                   (SELECT COUNT(*) FROM contacts WHERE company_id=c.id AND deleted_at IS NULL) as contact_count
            FROM companies c LEFT JOIN users u ON c.owner_id=u.id WHERE $w ORDER BY c.created_at DESC
        ");
        $stmt->execute($params); return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.first_name as owner_first_name, u.last_name as owner_last_name
            FROM companies c LEFT JOIN users u ON c.owner_id=u.id WHERE c.id=? AND c.deleted_at IS NULL
        ");
        $stmt->execute([$id]); return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO companies (name,email,phone,website,industry,address,city,state,zip,country,notes,owner_id,created_by)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([$data['name'],$data['email']??null,$data['phone']??null,$data['website']??null,$data['industry']??null,$data['address']??null,$data['city']??null,$data['state']??null,$data['zip']??null,$data['country']??null,$data['notes']??null,$data['owner_id']??getCurrentUserId(),getCurrentUserId()]);
        $id = $this->db->lastInsertId();
        logAudit(getCurrentUserId(),'create','companies',$id,null,$data);
        logActivity('company',$id,'created','Company created');
        return $id;
    }

    public function update($id, $data) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("
            UPDATE companies SET name=?,email=?,phone=?,website=?,industry=?,address=?,city=?,state=?,zip=?,country=?,notes=?,owner_id=? WHERE id=?
        ");
        $r = $stmt->execute([$data['name'],$data['email']??null,$data['phone']??null,$data['website']??null,$data['industry']??null,$data['address']??null,$data['city']??null,$data['state']??null,$data['zip']??null,$data['country']??null,$data['notes']??null,$data['owner_id']??$old['owner_id'],$id]);
        logAudit(getCurrentUserId(),'update','companies',$id,$old,$data);
        logActivity('company',$id,'updated','Company updated');
        return $r;
    }

    public function delete($id) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("UPDATE companies SET deleted_at=NOW() WHERE id=?");
        $r = $stmt->execute([$id]);
        logAudit(getCurrentUserId(),'delete','companies',$id,$old);
        return $r;
    }

    public function getCount() {
        $stmt = $this->db->prepare("SELECT COUNT(*) as cnt FROM companies WHERE deleted_at IS NULL AND (".getRecordFilterSQL('companies').")");
        $stmt->execute(); $r = $stmt->fetch(); return $r['cnt'];
    }
}
