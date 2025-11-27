<?php
require 'db.php';
require 'auth.php';
requireLogin();

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: clients.php');
exit;
