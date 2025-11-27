<?php
require 'db.php';
require 'header.php';

$stmt = $pdo->query("SELECT * FROM tasks ORDER BY due_date ASC");
$tasks = $stmt->fetchAll();

function translatePriority($p) {
    if ($p == 'baixa') return 'Baixa';
    if ($p == 'media') return 'Média';
    if ($p == 'alta') return 'Alta';
    return $p;
}

function translateStatus($s) {
    if ($s == 'pendente') return 'Pendente';
    if ($s == 'em_andamento') return 'Em Andamento';
    if ($s == 'concluida') return 'Concluída';
    return $s;
}
?>

<h2>Tarefas</h2>
<a href="task_save.php" class="btn">Adicionar Nova Tarefa</a>
<div class="card-grid">
    <?php foreach ($tasks as $task): ?>
        <div class="card priority-<?php echo htmlspecialchars($task['priority']); ?>">
            <h3><?php echo htmlspecialchars($task['title']); ?></h3>
            <p><strong>Vencimento:</strong> <?php echo htmlspecialchars($task['due_date']); ?></p>
            <p><strong>Prioridade:</strong> <?php echo translatePriority(htmlspecialchars($task['priority'])); ?></p>
            <p><strong>Status:</strong> <?php echo translateStatus(htmlspecialchars($task['status'])); ?></p>
            <p><?php echo nl2br(htmlspecialchars($task['description'])); ?></p>
            <div style="margin-top: 10px;">
                <a href="task_save.php?id=<?php echo $task['id']; ?>" class="btn btn-edit">Editar</a>
                <form action="task_delete.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Excluir</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require 'footer.php'; ?>
