<?php
require 'db.php';
require 'header.php';
requireAdmin();

$id = isset($_GET['id']) ? $_GET['id'] : null;
$user = ['name' => '', 'email' => '', 'role' => 'employee'];
$error = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    if (!$user) {
        echo "User not found";
        require 'footer.php';
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required";
    } else {
        if ($id) {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ?, password = ? WHERE id = ?");
                $stmt->execute([$name, $email, $role, $hashed_password, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
                $stmt->execute([$name, $email, $role, $id]);
            }
        } else {
            if (empty($password)) {
                $error = "Password is required for new users";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $hashed_password, $role]);
            }
        }
        if (!$error) {
            header('Location: employees.php');
            exit;
        }
    }
}
?>

<h2><?php echo $id ? 'Edit' : 'Add'; ?> Employee</h2>
<?php if ($error): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
    </div>
    <div class="form-group">
        <label>Role</label>
        <select name="role">
            <option value="employee" <?php if ($user['role'] == 'employee') echo 'selected'; ?>>Employee</option>
            <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
        </select>
    </div>
    <div class="form-group">
        <label>Password <?php echo $id ? '(Leave blank to keep current)' : ''; ?></label>
        <input type="password" name="password">
    </div>
    <button type="submit">Save</button>
    <a href="employees.php" class="btn btn-danger">Cancel</a>
</form>

<?php require 'footer.php'; ?>
