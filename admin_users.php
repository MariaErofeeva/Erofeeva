<?php
// admin_users.php - управление пользователями
requireRole('admin');

// Обработка добавления пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $login = trim($_POST['login']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (login, password, email, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$login, $password, $email, $role]);
        $success = "Пользователь добавлен!";
    } catch (Exception $e) {
        $error = "Ошибка: " . $e->getMessage();
    }
}

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Пользователь удалён";
    header("Location: ?page=users");
    exit;
}

// Сброс пароля
if (isset($_GET['reset_password'])) {
    $id = $_GET['reset_password'];
    $new_password = '123456';
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hashed, $id]);
    $success = "Пароль сброшен на: 123456";
    header("Location: ?page=users");
    exit;
}

// Получаем всех пользователей
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<h2>👤 Управление пользователями</h2>

<?php if (isset($success)): ?>
    <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Форма добавления -->
<div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
    <h3>➕ Добавить пользователя</h3>
    <form method="post" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
        <div class="form-group">
            <label>Логин:</label>
            <input type="text" name="login" required>
        </div>
        <div class="form-group">
            <label>Пароль:</label>
            <input type="text" name="password" value="123456" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Роль:</label>
            <select name="role">
                <option value="admin">Администратор</option>
                <option value="doctor">Врач</option>
                <option value="patient">Пациент</option>
            </select>
        </div>
        <div style="grid-column: span 2;">
            <button type="submit" name="add_user" class="btn-success">➕ Добавить</button>
        </div>
    </form>
</div>

<!-- Список пользователей -->
<h3>📋 Список пользователей</h3>
<?php if (count($users) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Логин</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['login']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <?php
                        $role_labels = [
                            'admin' => '👑 Админ',
                            'doctor' => '👨‍⚕️ Врач',
                            'patient' => '👤 Пациент'
                        ];
                        echo $role_labels[$user['role']] ?? $user['role'];
                        ?>
                    </td>
                    <td><?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></td>
                    <td>
                        <a href="?page=users&reset_password=<?= $user['id'] ?>" onclick="return confirm('Сбросить пароль?')" style="color: #007bff;">🔑</a>
                        <a href="?page=users&delete=<?= $user['id'] ?>" onclick="return confirm('Удалить?')" style="color: #dc3545; margin-left: 10px;">🗑️</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    瞄
<?php else: ?>
    <p>Нет пользователей</p>
<?php endif; ?>