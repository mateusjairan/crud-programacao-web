<?php
require 'db.php';
require 'header.php';

$stmt = $pdo->query("SELECT * FROM clients");
$clients = $stmt->fetchAll();
?>

<h2>Clientes</h2>
<a href="client_save.php" class="btn">Adicionar Novo Cliente</a>
<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Empresa</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?php echo htmlspecialchars($client['name']); ?></td>
                <td><?php echo htmlspecialchars($client['email']); ?></td>
                <td><?php echo htmlspecialchars($client['phone']); ?></td>
                <td><?php echo htmlspecialchars($client['company']); ?></td>
                <td>
                    <a href="client_save.php?id=<?php echo $client['id']; ?>" class="btn btn-edit">Editar</a>
                    <form action="client_delete.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'footer.php'; ?>
