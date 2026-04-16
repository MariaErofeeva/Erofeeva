<?php
requireRole('doctor');

$doctor_id = $_SESSION['doctor_id'];

// Статистика
$today_count = $pdo->prepare("SELECT COUNT(*) as cnt FROM appointments WHERE doctor_id = ? AND DATE(appointment_start) = CURDATE() AND status = 'scheduled'");
$today_count->execute([$doctor_id]);
$today_count = $today_count->fetch()['cnt'];

// Исправленный запрос - убираем ambiguous
$active_patients = $pdo->prepare("
    SELECT COUNT(DISTINCT mh.patient_id) as cnt 
    FROM medical_history mh 
    WHERE mh.doctor_id = ? AND mh.status = 'active'
");
$active_patients->execute([$doctor_id]);
$active_patients = $active_patients->fetch()['cnt'];

$total_appointments = $pdo->prepare("SELECT COUNT(*) as cnt FROM appointments WHERE doctor_id = ?");
$total_appointments->execute([$doctor_id]);
$total_appointments = $total_appointments->fetch()['cnt'];
?>

<h2>📊 Панель врача</h2>

<div class="stats">
    <div class="stat-card">
        <div class="stat-number"><?= $today_count ?></div>
        <div class="stat-label">Приёмов сегодня</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $active_patients ?></div>
        <div class="stat-label">Активных пациентов</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= $total_appointments ?></div>
        <div class="stat-label">Всего приёмов</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
    <!-- Быстрые действия -->
    <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
        <h3>⚡ Быстрые действия</h3>
        <ul style="list-style: none; padding: 0;">
            <li style="margin: 10px 0;">🔍 <a href="?page=appointments">Просмотреть все приёмы</a></li>
            <li style="margin: 10px 0;">📝 <a href="?page=appointments&today=1">Приёмы на сегодня</a></li>
            <li style="margin: 10px 0;">➕ <a href="?page=appointments&add=1">Записать пациента</a></li>
            <li style="margin: 10px 0;">📋 <a href="?page=medical_history">История болезней пациентов</a></li>
            <li style="margin: 10px 0;">🔬 <a href="?page=tests">Назначить анализы</a></li>
        </ul>
    </div>
    
    <!-- Сегодняшние приёмы -->
    <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
        <h3>📅 Сегодняшние приёмы</h3>
        <?php
        $today_apps = $pdo->prepare("
            SELECT a.*, p.first_name, p.last_name, p.middle_name
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            WHERE a.doctor_id = ? AND DATE(a.appointment_start) = CURDATE() AND a.status = 'scheduled'
            ORDER BY a.appointment_start
            LIMIT 5
        ");
        $today_apps->execute([$doctor_id]);
        $today_apps = $today_apps->fetchAll();
        ?>
        <?php if (count($today_apps) > 0): ?>
            <?php foreach ($today_apps as $app): ?>
                <div style="border-bottom: 1px solid #ddd; padding: 10px 0;">
                    <strong><?= date('H:i', strtotime($app['appointment_start'])) ?></strong> - 
                    <?= htmlspecialchars($app['last_name'] . ' ' . $app['first_name']) ?>
                    <a href="?page=appointments&edit=<?= $app['id'] ?>" style="float: right;">📝 Провести</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Нет приёмов на сегодня</p>
        <?php endif; ?>
    </div>
</div>