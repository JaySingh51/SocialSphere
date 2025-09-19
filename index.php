<?php
require_once 'config.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';

$db = new Database($db_config);
$user = new User($db);

if ($user->isLoggedIn()) {
    header('Location: profile.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Network - Welcome</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="welcome-box">
            <h1>Welcome to Social Network</h1>
            <p>Connect with friends and share your moments!</p>
            <div class="buttons">
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="signup.php" class="btn btn-secondary">Sign Up</a>
            </div>
        </div>
    </div>
</body>
</html>