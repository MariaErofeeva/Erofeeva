<?php
requireRole('admin');

// Статистика
$total_patients = $pdo->query("SELECT COUNT(*) as cnt FROM patients")->fetch()['cnt'];
$total_doctors = $pdo->query("SELECT COUNT(*) as cnt FROM doctors")->fetch()['cnt'];
$total_appointments = $pdo->query("SELECT COUNT(*) as cnt FROM appointments")->fetch()['cnt'];
$today_appointments = $pdo->query("SELECT COUNT(*) as cnt FROM appointments WHERE DATE(appointment_start) = CURDATE()")->fetch()['cnt'];

// Последние записи
$recent = $pdo->query("
    SELECT a.*, 
           CONCAT(p.last_name, ' ', p.first_name) as patient,
           CONCAT(d.last_name, ' ', d.first_name) as doctor
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    ORDER BY a.created_at DESC
    LIMIT 10
")->fetchAll();
?>

<h2>Панель администратора</h2>

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
    <div style="background: #667eea; color: white; padding: 20px; text-align: center; border-radius: 10px;">
        <div style="font-size: 36px;"><?= $total_patients ?></div>
        <div>Пациентов</div>
    </div>
    <div style="background: #764ba2; color: white; padding: 20px; text-align: center; border-radius: 10px;">
        <div style="font-size: 36px;"><?= $total_doctors ?></div>
        <div>Врачей</div>
    </div>
    <div style="background: #f093fb; color: white; padding: 20px; text-align: center; border-radius: 10px;">
        <div style="font-size: 36px;"><?= $total_appointments ?></div>
        <div>Всего приёмов</div>
    </div>
    <div style="background: #f5576c; color: white; padding: 20px; text-align: center; border-radius: 10px;">
        <div style="font-size: 36px;"><?= $today_appointments ?></div>
        <div>Приёмов сегодня</div>
    </div>
</div>

<h3>Последние записи на приём</h3>
<?php if (count($recent) > 0): ?>
    <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse;">
        <tr style="background: #667eea; color: white;">
            <th>Дата и время</th>
            <th>Пациент</th>
            <th>Врач</th>
            <th>Статус</th>
        </tr>
        <?php foreach ($recent as $r): ?>
            <tr>
                <td><?= date('d.m.Y H:i', strtotime($r['appointment_start'])) ?></td>
                <td><?= htmlspecialchars($r['patient']) ?></td>
                <td><?= htmlspecialchars($r['doctor']) ?></td>
                <td><?= $r['status'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Нет записей</p>
<?php endif; ?>