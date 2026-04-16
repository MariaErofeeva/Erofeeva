<?php
requireRole('doctor');

$doctor_id = $_SESSION['doctor_id'];

// Добавление диагноза
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_diagnosis'])) {
    $patient_id = $_POST['patient_id'];
    $diagnosis_id = $_POST['diagnosis_id'];
    $diagnosis_date = $_POST['diagnosis_date'];
    $doctor_notes = $_POST['doctor_notes'];
    
    $stmt = $pdo->prepare("INSERT INTO medical_history (patient_id, diagnosis_id, doctor_id, diagnosis_date, status, doctor_notes) VALUES (?, ?, ?, ?, 'active', ?)");
    $stmt->execute([$patient_id, $diagnosis_id, $doctor_id, $diagnosis_date, $doctor_notes]);
    $success = "Диагноз добавлен!";
}

// Закрытие диагноза
if (isset($_GET['close'])) {
    $id = $_GET['close'];
    $stmt = $pdo->prepare("UPDATE medical_history SET status = 'recovered', recovery_date = CURDATE() WHERE id = ? AND doctor_id = ?");
    $stmt->execute([$id, $doctor_id]);
    $success = "Диагноз закрыт!";
    header("Location: ?page=medical_history");
    exit;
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

// Список всех диагнозов (справочник)
$diagnoses = $pdo->query("SELECT * FROM diagnoses ORDER BY name")->fetchAll();

// История болезней врача
$history = $pdo->prepare("
    SELECT mh.*, 
           p.last_name, p.first_name, p.middle_name,
           d.name as diagnosis_name, d.icd10_code
    FROM medical_history mh
    JOIN patients p ON mh.patient_id = p.id
    JOIN diagnoses d ON mh.diagnosis_id = d.id
    WHERE mh.doctor_id = ?
    ORDER BY mh.diagnosis_date DESC
");
$history->execute([$doctor_id]);
$history = $history->fetchAll();
?>

<h2>📋 История болезней</h2>

<?php if (isset($success)): ?>
    <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
    <!-- Форма добавления диагноза -->
    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
        <h3>➕ Добавить диагноз</h3>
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
                <label>Диагноз:</label>
                <select name="diagnosis_id" required>
                    <option value="">-- выберите --</option>
                    <?php foreach ($diagnoses as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name'] . ' (' . $d['icd10_code'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Дата установки:</label>
                <input type="date" name="diagnosis_date" value="<?= date('Y-m-d') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Примечание:</label>
                <textarea name="doctor_notes" rows="3" placeholder="Дополнительная информация..."></textarea>
            </div>
            
            <button type="submit" name="add_diagnosis" class="btn-success">➕ Добавить</button>
        </form>
    </div>
    
    <!-- Список диагнозов -->
    <div>
        <h3>📋 Поставленные диагнозы</h3>
        <?php if (count($history) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Пациент</th>
                        <th>Диагноз</th>
                        <th>Код</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $h): ?>
                        <tr>
                            <td><?= htmlspecialchars($h['last_name'] . ' ' . $h['first_name']) ?></td>
                            <td><?= htmlspecialchars($h['diagnosis_name']) ?></td>
                            <td><?= $h['icd10_code'] ?></td>
                            <td><?= date('d.m.Y', strtotime($h['diagnosis_date'])) ?></td>
                            <td><?= $h['status'] == 'active' ? '🟢 Активен' : '✅ Закрыт' ?></td>
                            <td>
                                <?php if ($h['status'] == 'active'): ?>
                                    <a href="?page=medical_history&close=<?= $h['id'] ?>" onclick="return confirm('Закрыть диагноз?')" class="btn-small">✅ Закрыть</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            瞄
        <?php else: ?>
            <p>Нет поставленных диагнозов</p>
        <?php endif; ?>
    </div>
</div>