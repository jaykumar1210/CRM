<?php
/**
 * Permission / RBAC Functions
 */

$_permission_cache = [];

function getRolePermissions($roleId) {
    global $_permission_cache;
    if (isset($_permission_cache[$roleId])) return $_permission_cache[$roleId];
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("
        SELECT p.name FROM permissions p
        JOIN role_permissions rp ON p.id = rp.permission_id
        WHERE rp.role_id = ?
    ");
    $stmt->execute([$roleId]);
    $perms = [];
    while ($row = $stmt->fetch()) $perms[] = $row['name'];
    $_permission_cache[$roleId] = $perms;
    return $perms;
}

function hasPermission($permission) {
    if (!isset($_SESSION['role_id'])) return false;
    return in_array($permission, getRolePermissions($_SESSION['role_id']));
}

function requirePermission($permission) {
    if (!hasPermission($permission)) {
        $_SESSION['error'] = 'You do not have permission to access this resource.';
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

function canViewRecord($ownerId, $entity = 'contacts') {
    $role   = getCurrentUserRole();
    $userId = getCurrentUserId();
    if ($role === 'admin')                                    return true;
    if (hasPermission("view_all_{$entity}"))                 return true;
    if (hasPermission("view_team_{$entity}"))                return true;
    if (hasPermission("view_own_{$entity}") && $ownerId == $userId) return true;
    return false;
}

function canEditRecord($ownerId, $entity = 'contacts') {
    $role   = getCurrentUserRole();
    $userId = getCurrentUserId();
    if ($role === 'admin'   && hasPermission("edit_{$entity}")) return true;
    if ($role === 'manager' && hasPermission("edit_{$entity}")) return true;
    if ($ownerId == $userId && hasPermission("edit_{$entity}")) return true;
    return false;
}

function canDeleteRecord($ownerId, $entity = 'contacts') {
    $role   = getCurrentUserRole();
    $userId = getCurrentUserId();
    if ($role === 'admin'   && hasPermission("delete_{$entity}")) return true;
    if ($role === 'manager' && hasPermission("delete_{$entity}")) return true;
    if ($ownerId == $userId && hasPermission("delete_{$entity}")) return true;
    return false;
}

function getRecordFilterSQL($entity = 'contacts', $alias = '') {
    $role   = getCurrentUserRole();
    $userId = getCurrentUserId();
    $p      = $alias ? $alias . '.' : '';
    if ($role === 'admin')                        return '1=1';
    if (hasPermission("view_all_{$entity}"))      return '1=1';
    if (hasPermission("view_team_{$entity}"))     return '1=1';
    if (hasPermission("view_own_{$entity}"))      return "{$p}owner_id = {$userId}";
    return '1=0';
}

// Resolve only known record types; never interpolate user-supplied table names.
function requireRelatedAccess($type, $id, $edit = false) {
    $tables = ['contact'=>'contacts', 'company'=>'companies', 'deal'=>'deals', 'task'=>'tasks'];
    if (!isset($tables[$type]) || $id <= 0) {
        http_response_code(400);
        exit(json_encode(['success'=>false,'message'=>'Invalid record']));
    }
    $table = $tables[$type];
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM {$table} WHERE id=? AND deleted_at IS NULL");
    $stmt->execute([$id]);
    $record = $stmt->fetch();
    if ($table === 'tasks') {
        $owned = $record && ($record['assigned_to'] == getCurrentUserId() || $record['created_by'] == getCurrentUserId());
        $allowed = $record && ($edit ? (hasPermission('edit_tasks') && (isAdmin() || $owned)) : (isAdmin() || $owned));
    } else {
        $allowed = $record && ($edit ? canEditRecord($record['owner_id'], $table) : canViewRecord($record['owner_id'], $table));
    }
    if (!$allowed) {
        http_response_code(403);
        exit(json_encode(['success'=>false,'message'=>'Permission denied']));
    }
    return $record;
}
