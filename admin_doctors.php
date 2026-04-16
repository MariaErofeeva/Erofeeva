<?php
// admin_doctors.php - управление врачами
requireRole('admin');

// Обработка добавления
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_doctor'])) {
    $login = trim($_POST['login']);
    $password = password_hash('123456', PASSWORD_DEFAULT);
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $middle_name = trim($_POST['middle_name']);
    $specialization = trim($_POST['specialization']);
    $cabinet_number = trim($_POST['cabinet_number']);
    $phone = trim($_POST['phone']);
    $experience_years = $_POST['experience_years'];
    
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO users (login, password, email, role) VALUES (?, ?, ?, 'doctor')");
        $stmt->execute([$login, $password, $email]);
        
        $stmt = $pdo->prepare("INSERT INTO doctors (login, first_name, last_name, middle_name, specialization, cabinet_number, phone, email, experience_years) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$login, $first_name, $last_name, $middle_name, $specialization, $cabinet_number, $phone, $email, $experience_years]);
        
        $pdo->commit();
        $success = "Врач добавлен! Пароль: 123456";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Ошибка: " . $e->getMessage();
    }
}

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT login FROM doctors WHERE id = ?");
    $stmt->execute([$id]);
    $doctor = $stmt->fetch();
    
    if ($doctor) {
        $pdo->prepare("DELETE FROM users WHERE login = ?")->execute([$doctor['login']]);
        $success = "Врач удалён";
        header("Location: ?page=doctors");
        exit;
    }
}

$doctors = $pdo->query("
    SELECT d.*, u.created_at as registered_at
    FROM doctors d
    JOIN users u ON d.login = u.login
    ORDER BY d.id DESC
")->fetchAll();
?>

<h2>👨‍⚕️ Управление врачами</h2>

<?php if (isset($success)): ?>
    <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
    <h3>➕ Добавить врача</h3>
    <form method="post">
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
            <div class="form-group">
                <label>Логин:</label>
                <input type="text" name="login" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Фамилия:</label>
                <input type="text" name="last_name" required>
            </div>
            <div class="form-group">
                <label>Имя:</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="form-group">
                <label>Отчество:</label>
                <input type="text" name="middle_name">
            </div>
            <div class="form-group">
                <label>Специализация:</label>
                <input type="text" name="specialization" required>
            </div>
            <div class="form-group">
                <label>Кабинет:</label>
                <input type="text" name="cabinet_number" required>
            </div>
            <div class="form-group">
                <label>Телефон:</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>Стаж (лет):</label>
                <input type="number" name="experience_years" value="0">
            </div>
        </div>
        <button type="submit" name="add_doctor" class="btn-success">➕ Добавить</button>
    </form>
</div>

<h3>📋 Список врачей</h3>
<?php if (count($doctors) > 0): ?>
    <table>
        <thead>
            <tr><th>ID</th><th>ФИО</th><th>Специализация</th><th>Кабинет</th><th>Стаж</th><th>Действия</th></tr>
        </thead>
        <tbody>
            <?php foreach ($doctors as $doctor): ?>
                <tr>
                    <td><?= $doctor['id'] ?></td>
                    <td><?= htmlspecialchars($doctor['last_name'] . ' ' . $doctor['first_name']) ?></td>
                    <td><?= htmlspecialchars($doctor['specialization']) ?></td>
                    <td><?= $doctor['cabinet_number'] ?></td>
                    <td><?= $doctor['experience_years'] ?> лет</td>
                    <td><a href="?page=doctors&delete=<?= $doctor['id'] ?>" onclick="return confirm('Удалить?')" style="color: #dc3545;">🗑️</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Нет врачей</p>
<?php endif; ?>