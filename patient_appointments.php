<?php
requireRole('patient');

$patient_id = $_SESSION['patient_id'];

$appointments = $pdo->prepare("
    SELECT a.*, d.last_name, d.first_name, d.specialization
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_start DESC
");
$appointments->execute([$patient_id]);
$appointments = $appointments->fetchAll();
?>

<h2>📅 Мои приёмы</h2>

<?php if (count($appointments) > 0): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Дата и время</th>
                <th>Врач</th>
                <th>Специализация</th>
                <th>Статус</th>
                <th>Заключение</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $app): ?>
                <tr>
                    <td><?= date('d.m.Y H:i', strtotime($app['appointment_start'])) ?></td>
                    <td><?= htmlspecialchars($app['last_name'] . ' ' . $app['first_name']) ?></td>
                    <td><?= htmlspecialchars($app['specialization']) ?></td>
                    <td><?= $app['status'] == 'completed' ? '✅ Завершён' : '📅 Запланирован' ?></td>
                    <td><?= htmlspecialchars($app['doctor_conclusion'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    瞄
<?php else: ?>
    <p>Нет приёмов</p>
<?php endif; ?>