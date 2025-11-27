<?php
require 'db.php';
require 'header.php';

$stmt = $pdo->query("SELECT * FROM clients");
$clients = $stmt->fetchAll();
?>

<h2>Clients</h2>
<a href="client_save.php" class="btn">Add New Client</a>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Company</th>
            <th>Actions</th>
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
                    <a href="client_save.php?id=<?php echo $client['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="client_delete.php?id=<?php echo $client['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'footer.php'; ?>
