<?php
/**
 * Utility / Helper Functions
 */

function sanitize($data) {
    if (is_array($data)) {
        foreach ($data as $k => $v) $data[$k] = sanitize($v);
    } else {
        $data = htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
    return $data;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCSRFToken($token) {
    return is_string($token) && isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function formatDate($date, $format = 'M d, Y') {
    if (empty($date) || $date === '0000-00-00') return '-';
    return date($format, strtotime($date));
}

function formatDateTime($dt, $format = 'M d, Y g:i A') {
    if (empty($dt)) return '-';
    return date($format, strtotime($dt));
}

function formatCurrency($amount, $symbol = '$') {
    return $symbol . number_format((float)$amount, 2);
}

function timeAgo($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff/60)   . ' min ago';
    if ($diff < 86400)  return floor($diff/3600)  . ' hours ago';
    if ($diff < 604800) return floor($diff/86400) . ' days ago';
    return formatDate($datetime);
}

function redirect($url, $message = '', $type = 'success') {
    if ($message) $_SESSION[$type] = $message;
    header("Location: $url");
    exit;
}

function getFlashMessage($type = 'success') {
    if (isset($_SESSION[$type])) {
        $msg = $_SESSION[$type];
        unset($_SESSION[$type]);
        return $msg;
    }
    return null;
}

function logAudit($userId, $action, $tableName, $recordId, $oldValues = null, $newValues = null) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("
        INSERT INTO audit_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $userId, $action, $tableName, $recordId,
        $oldValues ? json_encode($oldValues) : null,
        $newValues ? json_encode($newValues) : null,
        $_SERVER['REMOTE_ADDR'] ?? null,
        $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
}

function logActivity($relatedType, $relatedId, $activityType, $description, $userId = null) {
    $db = Database::getInstance()->getConnection();
    if ($userId === null) $userId = getCurrentUserId();
    $stmt = $db->prepare("
        INSERT INTO activity_timeline (related_type, related_id, activity_type, description, user_id)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$relatedType, $relatedId, $activityType, $description, $userId]);
}

function paginate($total, $currentPage, $perPage = RECORDS_PER_PAGE) {
    $totalPages  = max(1, ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    return [
        'total_records'  => $total,
        'total_pages'    => $totalPages,
        'current_page'   => $currentPage,
        'records_per_page' => $perPage,
        'offset'         => ($currentPage - 1) * $perPage,
        'has_previous'   => $currentPage > 1,
        'has_next'       => $currentPage < $totalPages,
    ];
}

function getStatusBadge($status) {
    $map = [
        'pending'     => 'badge-warning',
        'in_progress' => 'badge-info',
        'completed'   => 'badge-success',
        'cancelled'   => 'badge-secondary',
        'lead'        => 'badge-secondary',
        'qualified'   => 'badge-info',
        'proposal'    => 'badge-primary',
        'negotiation' => 'badge-warning',
        'won'         => 'badge-success',
        'lost'        => 'badge-danger',
    ];
    $class = $map[$status] ?? 'badge-secondary';
    return "<span class='badge $class'>" . ucwords(str_replace('_',' ',$status)) . "</span>";
}

function getPriorityBadge($priority) {
    $map = [
        'low'    => 'badge-secondary',
        'medium' => 'badge-info',
        'high'   => 'badge-warning',
        'urgent' => 'badge-danger',
    ];
    $class = $map[$priority] ?? 'badge-secondary';
    return "<span class='badge $class'>" . ucfirst($priority) . "</span>";
}

function requireAjaxMutation() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit(json_encode(['success'=>false,'message'=>'Method not allowed']));
    }
    if (!verifyCSRFToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
        http_response_code(403);
        exit(json_encode(['success'=>false,'message'=>'Invalid CSRF token']));
    }
}
