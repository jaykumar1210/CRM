<?php
/**
 * AuditLog Model
 */
require_once __DIR__ . '/../config/database.php';

class AuditLog {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function getAll($filters = []) {
        $where = ["1=1"]; $params = [];
        if (!empty($filters['user_id']))    { $where[] = "a.user_id=?";    $params[] = $filters['user_id']; }
        if (!empty($filters['table_name'])) { $where[] = "a.table_name=?"; $params[] = $filters['table_name']; }
        if (!empty($filters['record_id']))  { $where[] = "a.record_id=?";  $params[] = $filters['record_id']; }
        if (!empty($filters['action']))     { $where[] = "a.action=?";     $params[] = $filters['action']; }
        $w = implode(' AND ',$where);
        $stmt = $this->db->prepare("
            SELECT a.*, u.first_name, u.last_name, u.username
            FROM audit_logs a LEFT JOIN users u ON a.user_id=u.id
            WHERE $w ORDER BY a.created_at DESC LIMIT 200
        ");
        $stmt->execute($params); return $stmt->fetchAll();
    }

    public function getTimeline($relatedType, $relatedId) {
        $stmt = $this->db->prepare("
            SELECT at.*, u.first_name, u.last_name
            FROM activity_timeline at LEFT JOIN users u ON at.user_id=u.id
            WHERE at.related_type=? AND at.related_id=?
            ORDER BY at.created_at DESC
        ");
        $stmt->execute([$relatedType, $relatedId]);
        return $stmt->fetchAll();
    }

    public function getNotes($relatedType, $relatedId) {
        $stmt = $this->db->prepare("
            SELECT n.*, CONCAT(u.first_name,' ',u.last_name) as created_by_name
            FROM notes n LEFT JOIN users u ON n.created_by=u.id
            WHERE n.related_type=? AND n.related_id=? AND n.deleted_at IS NULL
            ORDER BY n.created_at DESC
        ");
        $stmt->execute([$relatedType, $relatedId]);
        return $stmt->fetchAll();
    }
}
