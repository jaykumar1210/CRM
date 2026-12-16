<?php
/**
 * Application Configuration
 */

ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 1 : 0);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('APP_NAME', 'CRM System');
define('APP_VERSION', '1.0.0');
define('BASE_URL', '/crm');            // Change to your install path

date_default_timezone_set('America/New_York');

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_TIMEOUT', 3600);
define('RECORDS_PER_PAGE', 20);
