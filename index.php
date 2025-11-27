<?php
require 'db.php';
require 'header.php';
?>

<h2>Painel de Controle</h2>
<p>Bem-vindo, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>

<div class="card-grid">
    <div class="card">
        <h3>Clientes</h3>
        <p>Gerencie seus clientes.</p>
        <a href="clients.php" class="btn">Ver Clientes</a>
    </div>

    <div class="card">
        <h3>Tarefas</h3>
        <p>Gerencie tarefas e prioridades.</p>
        <a href="tasks.php" class="btn">Ver Tarefas</a>
    </div>

    <?php if (isAdmin()): ?>
    <div class="card">
        <h3>Funcionários</h3>
        <p>Gerencie funcionários e usuários.</p>
        <a href="employees.php" class="btn">Ver Funcionários</a>
    </div>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
