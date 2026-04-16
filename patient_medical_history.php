<?php
requireRole('patient');

$patient_id = $_SESSION['patient_id'];

$diagnoses = $pdo->prepare("
    SELECT mh.*, d.name, d.icd10_code, d.severity,
           doc.last_name as doctor_last, doc.first_name as doctor_first
    FROM medical_history mh
    JOIN diagnoses d ON mh.diagnosis_id = d.id
    JOIN doctors doc ON mh.doctor_id = doc.id
    WHERE mh.patient_id = ?
    ORDER BY mh.diagnosis_date DESC
");
$diagnoses->execute([$patient_id]);
$diagnoses = $diagnoses->fetchAll();
?>

<h2>📋 История болезней</h2>

<?php if (count($diagnoses) > 0): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Диагноз</th>
                <th>Код МКБ-10</th>
                <th>Врач</th>
                <th>Дата установки</th>
                <th>Дата закрытия</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($diagnoses as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['name']) ?></td>
                    <td><?= $d['icd10_code'] ?></td>
                    <td><?= htmlspecialchars($d['doctor_last'] . ' ' . $d['doctor_first']) ?></td>
                    <td><?= date('d.m.Y', strtotime($d['diagnosis_date'])) ?></td>
                    <td><?= $d['recovery_date'] ? date('d.m.Y', strtotime($d['recovery_date'])) : '-' ?></td>
                    <td><?= $d['status'] == 'active' ? '🟢 Активен' : '✅ Закрыт' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    瞄
<?php else: ?>
    <p>Нет истории болезней</p>
<?php endif; ?>