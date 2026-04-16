<?php
requireRole('doctor');

$doctor_id = $_SESSION['doctor_id'];

// Назначение анализа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_test'])) {
    $patient_id = $_POST['patient_id'];
    $test_type_id = $_POST['test_type_id'];
    $assignment_date = $_POST['assignment_date'];
    $due_date = $_POST['due_date'];
    
    $stmt = $pdo->prepare("INSERT INTO test_assignments (patient_id, doctor_id, test_type_id, assignment_date, due_date, status) VALUES (?, ?, ?, ?, ?, 'assigned')");
    $stmt->execute([$patient_id, $doctor_id, $test_type_id, $assignment_date, $due_date]);
    $success = "Анализ назначен!";
}

// Ввод результата
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_result'])) {
    $assignment_id = $_POST['assignment_id'];
    $result_value = $_POST['result_value'];
    $result_date = $_POST['result_date'];
    $is_normal = isset($_POST['is_normal']) ? 1 : 0;
    
    $stmt = $pdo->prepare("INSERT INTO test_results (assignment_id, result_value, result_date, ready_date, is_normal) VALUES (?, ?, ?, CURDATE(), ?)");
    $stmt->execute([$assignment_id, $result_value, $result_date, $is_normal]);
    
    $stmt = $pdo->prepare("UPDATE test_assignments SET status = 'completed' WHERE id = ?");
    $stmt->execute([$assignment_id]);
    $success = "Результат добавлен!";
}

// Список пациентов врача
$patients = $pdo->prepare("
    SELECT DISTINCT p.id, p.last_name, p.first_name, p.middle_name
    FROM patients p
    JOIN appointments a ON p.id = a.patient_id
    WHERE a.doctor_id = ?
    ORDER BY p.last_name
");
$patients->execute([$doctor_id]);
$patients = $patients->fetchAll();

// Типы анализов
$test_types = $pdo->query("SELECT * FROM test_types ORDER BY name")->fetchAll();

// Назначенные анализы
$assignments = $pdo->prepare("
    SELECT ta.*, 
           p.last_name, p.first_name, p.middle_name,
           tt.name as test_name,
           tr.result_value, tr.result_date, tr.is_normal
    FROM test_assignments ta
    JOIN patients p ON ta.patient_id = p.id
    JOIN test_types tt ON ta.test_type_id = tt.id
    LEFT JOIN test_results tr ON ta.id = tr.assignment_id
    WHERE ta.doctor_id = ?
    ORDER BY ta.assignment_date DESC
");
$assignments->execute([$doctor_id]);
$assignments = $assignments->fetchAll();
?>

<h2>🔬 Назначение анализов</h2>

<?php if (isset($success)): ?>
    <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
    <!-- Форма назначения анализа -->
    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
        <h3>➕ Назначить анализ</h3>
        <form method="post">
            <div class="form-group">
                <label>Пациент:</label>
                <select name="patient_id" required>
                    <option value="">-- выберите --</option>
                    <?php foreach ($patients as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['last_name'] . ' ' . $p['first_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Тип анализа:</label>
                <select name="test_type_id" required>
                    <option value="">-- выберите --</option>
                    <?php foreach ($test_types as $tt): ?>
                        <option value="<?= $tt['id'] ?>"><?= htmlspecialchars($tt['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Дата назначения:</label>
                <input type="date" name="assignment_date" value="<?= date('Y-m-d') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Срок сдачи:</label>
                <input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
            </div>
            
            <button type="submit" name="assign_test" class="btn-success">➕ Назначить</button>
        </form>
    </div>
    
    <!-- Список назначений -->
    <div>
        <h3>📋 Назначенные анализы</h3>
        <?php if (count($assignments) > 0): ?>
            <?php foreach ($assignments as $a): ?>
                <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 8px;">
                    <p><strong>Пациент:</strong> <?= htmlspecialchars($a['last_name'] . ' ' . $a['first_name']) ?></p>
                    <p><strong>Анализ:</strong> <?= htmlspecialchars($a['test_name']) ?></p>
                    <p><strong>Назначен:</strong> <?= date('d.m.Y', strtotime($a['assignment_date'])) ?></p>
                    <p><strong>Срок:</strong> <?= date('d.m.Y', strtotime($a['due_date'])) ?></p>
                    <p><strong>Статус:</strong> 
                        <?php
                        if ($a['status'] == 'assigned') echo '🟡 Назначен';
                        elseif ($a['status'] == 'in_progress') echo '🔵 В процессе';
                        elseif ($a['status'] == 'completed') echo '✅ Готов';
                        ?>
                    </p>
                    
                    <?php if ($a['result_value']): ?>
                        <p><strong>Результат:</strong> <?= htmlspecialchars($a['result_value']) ?></p>
                        <p><strong>Норма:</strong> <?= $a['is_normal'] ? '✅ В норме' : '⚠️ Отклонение' ?></p>
                    <?php elseif ($a['status'] != 'completed'): ?>
                        <details>
                            <summary style="cursor: pointer; color: #667eea;">📝 Ввести результат</summary>
                            <form method="post" style="margin-top: 15px;">
                                <input type="hidden" name="assignment_id" value="<?= $a['id'] ?>">
                                <div class="form-group">
                                    <label>Результат:</label>
                                    <input type="text" name="result_value" required>
                                </div>
                                <div class="form-group">
                                    <label>Дата сдачи:</label>
                                    <input type="date" name="result_date" value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="form-group">
                                    <label><input type="checkbox" name="is_normal"> В норме</label>
                                </div>
                                <button type="submit" name="add_result" class="btn-small">💾 Сохранить результат</button>
                            </form>
                        </details>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Нет назначенных анализов</p>
        <?php endif; ?>
    </div>
</div>