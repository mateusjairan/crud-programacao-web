<?php
require 'db.php';
require 'header.php';

$stmt = $pdo->query("SELECT * FROM tasks ORDER BY due_date ASC");
$tasks = $stmt->fetchAll();
?>

<h2>Tasks</h2>
<a href="task_save.php" class="btn">Add New Task</a>
<div class="card-grid">
    <?php foreach ($tasks as $task): ?>
        <div class="card priority-<?php echo htmlspecialchars($task['priority']); ?>">
            <h3><?php echo htmlspecialchars($task['title']); ?></h3>
            <p><strong>Due:</strong> <?php echo htmlspecialchars($task['due_date']); ?></p>
            <p><strong>Priority:</strong> <?php echo ucfirst(htmlspecialchars($task['priority'])); ?></p>
            <p><strong>Status:</strong> <?php echo ucfirst(str_replace('_', ' ', htmlspecialchars($task['status']))); ?></p>
            <p><?php echo nl2br(htmlspecialchars($task['description'])); ?></p>
            <div style="margin-top: 10px;">
                <a href="task_save.php?id=<?php echo $task['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="task_delete.php?id=<?php echo $task['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require 'footer.php'; ?>
