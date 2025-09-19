<?php
require_once 'config.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';

$db = new Database($db_config);
$user = new User($db);

// CSRF protection - only allow POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCSRF($_POST['csrf_token'] ?? '')) {
    $user->logout();
    header('Location: index.php');
    exit();
} else {
    // If not a valid POST request, redirect to profile
    header('Location: profile.php');
    exit();
}
?>