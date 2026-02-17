<?php
/**
 * User Model
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

class User {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function getAll($filters = []) {
        $where  = ["u.deleted_at IS NULL"]; $params = [];
        if (!empty($filters['search'])) {
            $where[] = "(u.username LIKE ? OR u.email LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $s = '%'.$filters['search'].'%';
            $params = array_merge($params, [$s,$s,$s,$s]);
        }
        if (!empty($filters['role_id'])) { $where[] = "u.role_id = ?"; $params[] = $filters['role_id']; }
        $w = implode(' AND ', $where);
        $stmt = $this->db->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id=r.id WHERE $w ORDER BY u.created_at DESC");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id=r.id WHERE u.id=? AND u.deleted_at IS NULL");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO users (username,email,password,first_name,last_name,role_id,is_active) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$data['username'],$data['email'],password_hash($data['password'],PASSWORD_DEFAULT),$data['first_name'],$data['last_name'],$data['role_id'],$data['is_active']??1]);
        $id = $this->db->lastInsertId();
        logAudit(getCurrentUserId(),'create','users',$id,null,$data);
        return $id;
    }

    public function update($id, $data) {
        $old = $this->getById($id);
        $fields = []; $params = [];
        $cols = ['username','email','first_name','last_name','role_id','is_active'];
        foreach ($cols as $c) { if (isset($data[$c])) { $fields[] = "$c=?"; $params[] = $data[$c]; } }
        if (!empty($data['password'])) { $fields[] = "password=?"; $params[] = password_hash($data['password'],PASSWORD_DEFAULT); }
        $params[] = $id;
        $stmt = $this->db->prepare("UPDATE users SET ".implode(',',$fields)." WHERE id=?");
        $r = $stmt->execute($params);
        logAudit(getCurrentUserId(),'update','users',$id,$old,$data);
        return $r;
    }

    public function delete($id) {
        $old = $this->getById($id);
        $stmt = $this->db->prepare("UPDATE users SET deleted_at=NOW() WHERE id=?");
        $r = $stmt->execute([$id]);
        logAudit(getCurrentUserId(),'delete','users',$id,$old);
        return $r;
    }

    public function getRoles() {
        return $this->db->query("SELECT * FROM roles ORDER BY id")->fetchAll();
    }

    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT id FROM users WHERE email=? AND deleted_at IS NULL";
        $params = [$email];
        if ($excludeId) { $sql .= " AND id!=?"; $params[] = $excludeId; }
        $stmt = $this->db->prepare($sql); $stmt->execute($params);
        return $stmt->fetch() !== false;
    }

    public function usernameExists($username, $excludeId = null) {
        $sql = "SELECT id FROM users WHERE username=? AND deleted_at IS NULL";
        $params = [$username];
        if ($excludeId) { $sql .= " AND id!=?"; $params[] = $excludeId; }
        $stmt = $this->db->prepare($sql); $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
}
