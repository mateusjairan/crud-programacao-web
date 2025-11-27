<?php
require 'db.php';
require 'auth.php';
requireAdmin();

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    if ($id == $_SESSION['user_id']) {
        die("Cannot delete yourself");
    }
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: employees.php');
exit;
