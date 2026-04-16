<?php
requireRole('doctor');

$doctor_id = $_SESSION['doctor_id'];

// Добавление нового приёма
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_appointment'])) {
    $patient_id = $_POST['patient_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $appointment_start = $appointment_date . ' ' . $appointment_time;
    $appointment_end = date('Y-m-d H:i:s', strtotime($appointment_start . ' +30 minutes'));
    
    $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_start, appointment_end, status) VALUES (?, ?, ?, ?, 'scheduled')");
    $stmt->execute([$patient_id, $doctor_id, $appointment_start, $appointment_end]);
    $success = "Приём добавлен!";
}

// Завершение приёма
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    $complaints = $_POST['complaints'];
    $conclusion = $_POST['conclusion'];
    
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'completed', complaints = ?, doctor_conclusion = ? WHERE id = ? AND doctor_id = ?");
    $stmt->execute([$complaints, $conclusion, $appointment_id, $doctor_id]);
    $success = "Приём завершён!";
}

// Отмена приёма
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND doctor_id = ?");
    $stmt->execute([$id, $doctor_id]);
    $success = "Приём отменён";
    header("Location: ?page=appointments");
    exit;
}

// Получение списка пациентов для формы
$patients = $pdo->query("SELECT id, last_name, first_name, middle_name FROM patients ORDER BY last_name")->fetchAll();

// Фильтрация приёмов
$filter = $_GET['filter'] ?? 'all';
$today = date('Y-m-d');

if ($filter == 'today') {
    $sql = "SELECT a.*, p.first_name, p.last_name, p.middle_name, p.phone 
            FROM appointments a 
            JOIN patients p ON a.patient_id = p.id 
            WHERE a.doctor_id = ? AND DATE(a.appointment_start) = ? 
            ORDER BY a.appointment_start";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$doctor_id, $today]);
} elseif ($filter == 'upcoming') {
    $sql = "SELECT a.*, p.first_name, p.last_name, p.middle_name, p.phone 
            FROM appointments a 
            JOIN patients p ON a.patient_id = p.id 
            WHERE a.doctor_id = ? AND a.appointment_start > NOW() AND a.status = 'scheduled'
            ORDER BY a.appointment_start";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$doctor_id]);
} else {
    $sql = "SELECT a.*, p.first_name, p.last_name, p.middle_name, p.phone 
            FROM appointments a 
            JOIN patients p ON a.patient_id = p.id 
            WHERE a.doctor_id = ? 
            ORDER BY a.appointment_start DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$doctor_id]);
}
$appointments = $stmt->fetchAll();

// Редактирование приёма
$edit_appointment = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("
        SELECT a.*, p.first_name, p.last_name, p.middle_name, p.birth_date, p.phone
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        WHERE a.id = ? AND a.doctor_id = ?
    ");
    $stmt->execute([$_GET['edit'], $doctor_id]);
    $edit_appointment = $stmt->fetch();
}

// Форма добавления нового приёма
$show_add_form = isset($_GET['add']);
?>

<h2>📅 Управление приёмами</h2>

<?php if (isset($success)): ?>
    <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<!-- Фильтры -->
<div style="margin-bottom: 20px;">
    <a href="?page=appointments&filter=all" class="btn">Все</a>
    <a href="?page=appointments&filter=today" class="btn">Сегодня</a>
    <a href="?page=appointments&filter=upcoming" class="btn">Предстоящие</a>
    <a href="?page=appointments&add=1" class="btn btn-success">Записать пациента</a>
</div>

<!-- Форма добавления приёма -->
<?php if ($show_add_form): ?>
<div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
    <h3>➕ Запись пациента на приём</h3>
    <form method="post">
        <div class="form-group">
            <label>Пациент:</label>
            <select name="patient_id" required>
                <option value="">-- выберите --</option>
                <?php foreach ($patients as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['last_name'] . ' ' . $p['first_name'] . ' ' . ($p['middle_name'] ?? '')) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Дата:</label>
            <input type="date" name="appointment_date" required>
        </div>
        <div class="form-group">
            <label>Время:</label>
            <input type="time" name="appointment_time" required>
        </div>
        <button type="submit" name="add_appointment" class="btn-success">➕ Записать</button>
        <a href="?page=appointments" class="btn">Отмена</a>
    </form>
</div>
<?php endif; ?>

<!-- Форма проведения приёма -->
<?php if ($edit_appointment): ?>
<div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
    <h3>📝 Проведение приёма</h3>
    <p><strong>Пациент:</strong> <?= htmlspecialchars($edit_appointment['last_name'] . ' ' . $edit_appointment['first_name']) ?></p>
    <p><strong>Дата и время:</strong> <?= date('d.m.Y H:i', strtotime($edit_appointment['appointment_start'])) ?></p>
    <p><strong>Телефон:</strong> <?= htmlspecialchars($edit_appointment['phone'] ?? '-') ?></p>
    
    <form method="post">
        <input type="hidden" name="appointment_id" value="<?= $edit_appointment['id'] ?>">
        
        <div class="form-group">
            <label>Жалобы пациента:</label>
            <textarea name="complaints" rows="3" placeholder="Опишите жалобы..."><?= htmlspecialchars($edit_appointment['complaints'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Заключение врача (диагноз, назначения):</label>
            <textarea name="conclusion" rows="5" placeholder="Диагноз, рекомендации, лечение..." required></textarea>
        </div>
        
        <button type="submit" name="complete_appointment" class="btn-success">✅ Завершить приём</button>
        <a href="?page=appointments" class="btn">Отмена</a>
    </form>
</div>
<?php endif; ?>

<!-- Список приёмов -->
<h3>📋 Список приёмов (<?= count($appointments) ?>)</h3>
<?php if (count($appointments) > 0): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Дата и время</th>
                <th>Пациент</th>
                <th>Телефон</th>
                <th>Жалобы</th>
                <th>Заключение</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $app): ?>
                <tr>
                    <td><?= date('d.m.Y H:i', strtotime($app['appointment_start'])) ?></td>
                    <td><?= htmlspecialchars($app['last_name'] . ' ' . $app['first_name']) ?></td>
                    <td><?= htmlspecialchars($app['phone'] ?? '-') ?></td>
                    <td><?= htmlspecialchars(mb_substr($app['complaints'] ?? '-', 0, 50)) ?></td>
                    <td><?= htmlspecialchars(mb_substr($app['doctor_conclusion'] ?? '-', 0, 50)) ?></td>
                    <td>
                        <?php
                        if ($app['status'] == 'scheduled') echo '🟡 Запланирован';
                        elseif ($app['status'] == 'completed') echo '✅ Завершён';
                        elseif ($app['status'] == 'cancelled') echo '❌ Отменён';
                        ?>
                    </td>
                    <td>
                        <?php if ($app['status'] == 'scheduled'): ?>
                            <a href="?page=appointments&edit=<?= $app['id'] ?>" class="btn-small">📝 Провести</a>
                            <a href="?page=appointments&cancel=<?= $app['id'] ?>" onclick="return confirm('Отменить приём?')" class="btn-small" style="background: #dc3545;">❌ Отменить</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Нет приёмов</p>
<?php endif; ?>