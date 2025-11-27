<?php
require 'db.php';
require 'header.php';
requireAdmin();

$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();
?>

<h2>Funcionários</h2>
<a href="employee_save.php" class="btn">Adicionar Novo Funcionário</a>
<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Cargo</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['role'] == 'admin' ? 'Administrador' : 'Funcionário'); ?></td>
                <td>
                    <a href="employee_save.php?id=<?php echo $user['id']; ?>" class="btn btn-edit">Editar</a>
                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <form action="employee_delete.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Excluir</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'footer.php'; ?>
