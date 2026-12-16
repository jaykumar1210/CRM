<?php
/**
 * Authentication Functions
 */

require_once __DIR__ . '/../config/database.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        logout();
        header('Location: ' . BASE_URL . '/login.php?timeout=1');
        exit;
    }
    // Refresh account status and role so deactivation or permission changes take effect.
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare('SELECT u.role_id, r.name AS role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=? AND u.is_active=1 AND u.deleted_at IS NULL');
    $stmt->execute([getCurrentUserId()]);
    $user = $stmt->fetch();
    if (!$user) {
        logout();
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
    $_SESSION['role_id'] = $user['role_id'];
    $_SESSION['user_role'] = $user['role_name'];
    $_SESSION['last_activity'] = time();
}

function login($username, $password) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("
        SELECT u.*, r.name as role_name
        FROM users u
        JOIN roles r ON u.role_id = r.id
        WHERE u.username = ? AND u.is_active = 1 AND u.deleted_at IS NULL
    ");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['username']   = $user['username'];
        $_SESSION['user_role']  = $user['role_name'];
        $_SESSION['role_id']    = $user['role_id'];
        $_SESSION['full_name']  = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['last_activity'] = time();
        logAudit($user['id'], 'login', 'users', $user['id']);
        return true;
    }
    return false;
}

function logout() {
    if (isset($_SESSION['user_id'])) {
        logAudit($_SESSION['user_id'], 'logout', 'users', $_SESSION['user_id']);
    }
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"], $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function getCurrentUserId()   { return $_SESSION['user_id']   ?? null; }
function getCurrentUserRole() { return $_SESSION['user_role'] ?? null; }
function getCurrentUserName() { return $_SESSION['full_name'] ?? 'Guest'; }
function isAdmin()   { return getCurrentUserRole() === 'admin'; }
function isManager() { return getCurrentUserRole() === 'manager'; }
function isStaff()   { return getCurrentUserRole() === 'staff'; }
