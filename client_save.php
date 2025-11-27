<?php
require 'db.php';
require 'header.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
$client = ['name' => '', 'email' => '', 'phone' => '', 'company' => ''];
$error = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch();
    if (!$client) {
        echo "Cliente não encontrado";
        require 'footer.php';
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $company = $_POST['company'];

    if (empty($name)) {
        $error = "Nome é obrigatório";
    } else {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE clients SET name = ?, email = ?, phone = ?, company = ? WHERE id = ?");
            $stmt->execute([$name, $email, $phone, $company, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO clients (name, email, phone, company) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $company]);
        }
        header('Location: clients.php');
        exit;
    }
}
?>

<h2><?php echo $id ? 'Editar' : 'Adicionar'; ?> Cliente</h2>
<?php if ($error): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Nome</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($client['name']); ?>" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($client['email']); ?>">
    </div>
    <div class="form-group">
        <label>Telefone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($client['phone']); ?>">
    </div>
    <div class="form-group">
        <label>Empresa</label>
        <input type="text" name="company" value="<?php echo htmlspecialchars($client['company']); ?>">
    </div>
    <button type="submit">Salvar</button>
    <a href="clients.php" class="btn btn-danger">Cancelar</a>
</form>

<?php require 'footer.php'; ?>
