<?php
require 'db.php';
require 'auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? $_POST['id'] : null;

    if ($id) {
        if ($id == $_SESSION['user_id']) {
            die("Não é possível excluir você mesmo");
        }
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header('Location: employees.php');
exit;
