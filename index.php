<?php
require 'db.php';
require 'header.php';
?>

<h2>Dashboard</h2>
<p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>

<div class="card-grid">
    <div class="card">
        <h3>Clients</h3>
        <p>Manage your clients.</p>
        <a href="clients.php" class="btn">View Clients</a>
    </div>

    <div class="card">
        <h3>Tasks</h3>
        <p>Manage tasks and priorities.</p>
        <a href="tasks.php" class="btn">View Tasks</a>
    </div>

    <?php if (isAdmin()): ?>
    <div class="card">
        <h3>Employees</h3>
        <p>Manage employees and users.</p>
        <a href="employees.php" class="btn">View Employees</a>
    </div>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
