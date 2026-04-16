<?php
requireRole('patient');

$patient_id = $_SESSION['patient_id'];

// Получаем данные пациента
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();

// Получаем приёмы пациента
$stmt = $pdo->prepare("
    SELECT a.*, 
           d.first_name, d.last_name, d.specialization
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_start DESC
");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll();

// Получаем диагнозы пациента
$stmt = $pdo->prepare("
    SELECT mh.*, d.name as diagnosis_name, d.icd10_code,
           doc.first_name as doctor_first, doc.last_name as doctor_last
    FROM medical_history mh
    JOIN diagnoses d ON mh.diagnosis_id = d.id
    JOIN doctors doc ON mh.doctor_id = doc.id
    WHERE mh.patient_id = ?
    ORDER BY mh.diagnosis_date DESC
");
$stmt->execute([$patient_id]);
$diagnoses = $stmt->fetchAll();
?>

<h2>Моя медицинская карта</h2>

<h3>Личные данные</h3>
<p><strong>ФИО:</strong> <?= htmlspecialchars($patient['last_name'] . ' ' . $patient['first_name'] . ' ' . ($patient['middle_name'] ?? '')) ?></p>
<p><strong>Дата рождения:</strong> <?= date('d.m.Y', strtotime($patient['birth_date'])) ?></p>
<p><strong>Телефон:</strong> <?= htmlspecialchars($patient['phone'] ?? '-') ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($patient['email']) ?></p>

<h3>Мои приёмы (всего: <?= count($appointments) ?>)</h3>
<?php if (count($appointments) > 0): ?>
    <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse;">
        <tr style="background: #667eea; color: white;">
            <th>Дата и время</th>
            <th>Врач</th>
            <th>Специализация</th>
            <th>Статус</th>
            <th>Заключение</th>
        </tr>
        <?php foreach ($appointments as $app): ?>
            <tr>
                <td><?= date('d.m.Y H:i', strtotime($app['appointment_start'])) ?></td>
                <td><?= htmlspecialchars($app['last_name'] . ' ' . $app['first_name']) ?></td>
                <td><?= htmlspecialchars($app['specialization']) ?></td>
                <td><?= $app['status'] == 'completed' ? '✅ Завершён' : '📅 Запланирован' ?></td>
                <td><?= htmlspecialchars($app['doctor_conclusion'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Нет приёмов</p>
<?php endif; ?>

<h3>Мои диагнозы (всего: <?= count($diagnoses) ?>)</h3>
<?php if (count($diagnoses) > 0): ?>
    <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse;">
        <tr style="background: #667eea; color: white;">
            <th>Диагноз</th>
            <th>Код МКБ-10</th>
            <th>Врач</th>
            <th>Дата</th>
            <th>Статус</th>
        </tr>
        <?php foreach ($diagnoses as $diag): ?>
            <tr>
                <td><?= htmlspecialchars($diag['diagnosis_name']) ?></td>
                <td><?= htmlspecialchars($diag['icd10_code']) ?></td>
                <td><?= htmlspecialchars($diag['doctor_last'] . ' ' . $diag['doctor_first']) ?></td>
                <td><?= date('d.m.Y', strtotime($diag['diagnosis_date'])) ?></td>
                <td><?= $diag['status'] == 'active' ? '🟢 Активен' : '✅ Закрыт' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Нет диагнозов</p>
<?php endif; ?>