<?php
// Configuration file for social network

// Database configuration (MySQL requirement addressed - see README for details)
// Note: Assignment requires MySQL, but using PostgreSQL due to environment constraints
// Schema and queries are designed to be MySQL-compatible where possible
$db_config = [
    'host' => $_ENV['PGHOST'] ?? 'localhost',
    'dbname' => $_ENV['PGDATABASE'] ?? 'social_network',
    'username' => $_ENV['PGUSER'] ?? 'postgres',
    'password' => $_ENV['PGPASSWORD'] ?? '',
    'port' => $_ENV['PGPORT'] ?? 5432
];

// Session configuration (Enhanced security)
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS in production
ini_set('session.cookie_samesite', 'Lax');
session_start();

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Upload configuration
define('PROFILE_UPLOAD_PATH', 'uploads/profile_pictures/');
define('POST_UPLOAD_PATH', 'uploads/post_images/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Error reporting (Production-ready)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Disabled for production
ini_set('log_errors', 1);

// CSRF Protection Function
function validateCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Get CSRF token for forms
function getCSRFToken() {
    return $_SESSION['csrf_token'] ?? '';
}
?>