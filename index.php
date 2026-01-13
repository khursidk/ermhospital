<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to Login System</h1>
        
        <?php if (is_logged_in()): ?>
            <div class="alert success">
                You are already logged in! 
                <a href="dashboard.php">Go to Dashboard</a> or 
                <a href="logout.php">Logout</a>
            </div>
        <?php else: ?>
            <div class="options">
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn btn-secondary">Register</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>