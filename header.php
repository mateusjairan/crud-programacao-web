<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1>Company Manager</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="clients.php">Clients</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="tasks.php">Tasks</a></li>
                    <?php endif; ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="employees.php">Employees</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['name']); ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="container">
