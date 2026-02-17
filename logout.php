<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php'; // make sure logAudit() is loaded
require_once __DIR__ . '/includes/auth.php';      // auth.php uses the same logAudit()

// Logout the current user
logout();

// Redirect to login page
header('Location: ' . BASE_URL . '/login.php');
exit;
