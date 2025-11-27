<?php
require 'db.php';
require 'header.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
$task = [
    'title' => '',
    'description' => '',
    'due_date' => '',
    'priority' => 'media',
    'status' => 'pendente'
];
$error = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $task = $stmt->fetch();
    if (!$task) {
        echo "Tarefa não encontrada";
        require 'footer.php';
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $priority = $_POST['priority'];
    $status = isset($_POST['status']) ? $_POST['status'] : 'pendente';

    if (empty($title) || empty($due_date)) {
        $error = "Título e Data de Vencimento são obrigatórios";
    } else {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, due_date = ?, priority = ?, status = ? WHERE id = ?");
            $stmt->execute([$title, $description, $due_date, $priority, $status, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO tasks (title, description, due_date, priority, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $due_date, $priority, $status]);
        }
        header('Location: tasks.php');
        exit;
    }
}
?>

<h2><?php echo $id ? 'Editar' : 'Adicionar'; ?> Tarefa</h2>
<?php if ($error): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Título</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required>
    </div>
    <div class="form-group">
        <label>Descrição</label>
        <textarea name="description" rows="5"><?php echo htmlspecialchars($task['description']); ?></textarea>
    </div>
    <div class="form-group">
        <label>Data de Vencimento</label>
        <input type="date" name="due_date" value="<?php echo htmlspecialchars($task['due_date']); ?>" required>
    </div>
    <div class="form-group">
        <label>Prioridade</label>
        <select name="priority">
            <option value="baixa" <?php if ($task['priority'] == 'baixa') echo 'selected'; ?>>Baixa</option>
            <option value="media" <?php if ($task['priority'] == 'media') echo 'selected'; ?>>Média</option>
            <option value="alta" <?php if ($task['priority'] == 'alta') echo 'selected'; ?>>Alta</option>
        </select>
    </div>
    <?php if ($id): ?>
    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="pendente" <?php if ($task['status'] == 'pendente') echo 'selected'; ?>>Pendente</option>
            <option value="em_andamento" <?php if ($task['status'] == 'em_andamento') echo 'selected'; ?>>Em Andamento</option>
            <option value="concluida" <?php if ($task['status'] == 'concluida') echo 'selected'; ?>>Concluída</option>
        </select>
    </div>
    <?php endif; ?>
    <button type="submit">Salvar</button>
    <a href="tasks.php" class="btn btn-danger">Cancelar</a>
</form>

<?php require 'footer.php'; ?>
