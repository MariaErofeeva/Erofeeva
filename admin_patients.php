<?php
// admin_patients.php - управление пациентами
requireRole('admin');

// Обработка добавления
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_patient'])) {
    $login = trim($_POST['login']);
    $password = password_hash('123456', PASSWORD_DEFAULT);
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $middle_name = trim($_POST['middle_name']);
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO users (login, password, email, role) VALUES (?, ?, ?, 'patient')");
        $stmt->execute([$login, $password, $email]);
        
        $stmt = $pdo->prepare("INSERT INTO patients (login, first_name, last_name, middle_name, birth_date, gender, phone, address, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$login, $first_name, $last_name, $middle_name, $birth_date, $gender, $phone, $address, $email]);
        
        $pdo->commit();
        $success = "Пациент успешно добавлен! Пароль: 123456";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Ошибка: " . $e->getMessage();
    }
}

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT login FROM patients WHERE id = ?");
    $stmt->execute([$id]);
    $patient = $stmt->fetch();
    
    if ($patient) {
        $pdo->prepare("DELETE FROM users WHERE login = ?")->execute([$patient['login']]);
        $success = "Пациент удалён";
        header("Location: ?page=patients");
        exit;
    }
}

// Получаем список пациентов
$patients = $pdo->query("
    SELECT p.*, u.created_at as registered_at
    FROM patients p
    JOIN users u ON p.login = u.login
    ORDER BY p.id DESC
")->fetchAll();
?>

<h2>👥 Управление пациентами</h2>

<?php if (isset($success)): ?>
    <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Форма добавления -->
<div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
    <h3>➕ Добавить пациента</h3>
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
                <label>Дата рождения:</label>
                <input type="date" name="birth_date" required>
            </div>
            <div class="form-group">
                <label>Пол:</label>
                <select name="gender">
                    <option value="male">Мужской</option>
                    <option value="female">Женский</option>
                </select>
            </div>
            <div class="form-group">
                <label>Телефон:</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>Адрес:</label>
                <textarea name="address" rows="2"></textarea>
            </div>
        </div>
        <button type="submit" name="add_patient" class="btn-success">➕ Добавить</button>
    </form>
</div>

<!-- Список пациентов -->
<h3>📋 Список пациентов</h3>
<?php if (count($patients) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Дата рождения</th>
                <th>Телефон</th>
                <th>Email</th>
                <th>Дата регистрации</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $patient): ?>
                <tr>
                    <td><?= $patient['id'] ?></td>
                    <td><?= htmlspecialchars($patient['last_name'] . ' ' . $patient['first_name'] . ' ' . ($patient['middle_name'] ?? '')) ?></td>
                    <td><?= date('d.m.Y', strtotime($patient['birth_date'])) ?></td>
                    <td><?= htmlspecialchars($patient['phone'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($patient['email']) ?></td>
                    <td><?= date('d.m.Y', strtotime($patient['registered_at'])) ?></td>
                    <td>
                        <a href="?page=patients&delete=<?= $patient['id'] ?>" onclick="return confirm('Удалить?')" style="color: #dc3545;">🗑️</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Нет пациентов</p>
<?php endif; ?>