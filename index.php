<?php
require_once 'config.php';
require_once 'auth.php';
requireLogin();

$role = $_SESSION['role'];
$full_name = $_SESSION['full_name'] ?? $_SESSION['login'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поликлиника - Личный кабинет</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <h1>Поликлиника</h1>
                <p>Медицинская информационная система</p>
            </div>
            <div class="user-info">
                <div class="user-name"><?= htmlspecialchars($full_name) ?></div>
                <div class="user-role">
                    <?php 
                        if ($role == 'admin') echo '👑 Администратор';
                        elseif ($role == 'doctor') echo '👨‍⚕️ Врач';
                        else echo '👤 Пациент';
                    ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="menu">
            <ul>
                <?php if ($role == 'admin'): ?>
                    <li><a href="?page=dashboard" class="<?= ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'active' : '' ?>">📊 Панель управления</a></li>
                    <li><a href="?page=patients" class="<?= ($_GET['page'] ?? '') == 'patients' ? 'active' : '' ?>">👥 Пациенты</a></li>
                    <li><a href="?page=doctors" class="<?= ($_GET['page'] ?? '') == 'doctors' ? 'active' : '' ?>">👨‍⚕️ Врачи</a></li>
                    <li><a href="?page=users" class="<?= ($_GET['page'] ?? '') == 'users' ? 'active' : '' ?>">👤 Пользователи</a></li>
                    <li><a href="logout.php" class="logout-btn">🚪 Выход</a></li>
                    
                <?php elseif ($role == 'doctor'): ?>
                    <li><a href="?page=dashboard" class="<?= ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'active' : '' ?>">📊 Панель врача</a></li>
                    <li><a href="?page=appointments" class="<?= ($_GET['page'] ?? '') == 'appointments' ? 'active' : '' ?>">📅 Приёмы</a></li>
                    <li><a href="?page=medical_history" class="<?= ($_GET['page'] ?? '') == 'medical_history' ? 'active' : '' ?>">📋 История болезней</a></li>
                    <li><a href="?page=tests" class="<?= ($_GET['page'] ?? '') == 'tests' ? 'active' : '' ?>">🔬 Анализы</a></li>
                    <li><a href="logout.php" class="logout-btn">🚪 Выход</a></li>
                    
                <?php else: ?>
                    <li><a href="?page=dashboard" class="<?= ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'active' : '' ?>">📊 Моя карта</a></li>
                    <li><a href="?page=appointments" class="<?= ($_GET['page'] ?? '') == 'appointments' ? 'active' : '' ?>">📅 Мои приёмы</a></li>
                    <li><a href="?page=medical_history" class="<?= ($_GET['page'] ?? '') == 'medical_history' ? 'active' : '' ?>">📋 История болезней</a></li>
                    <li><a href="?page=tests" class="<?= ($_GET['page'] ?? '') == 'tests' ? 'active' : '' ?>">🔬 Мои анализы</a></li>
                    <li><a href="logout.php" class="logout-btn">🚪 Выход</a></li>
                <?php endif; ?>
            </ul>
        </div>
        
        <div class="content">
            <?php
            $page = $_GET['page'] ?? 'dashboard';
            
            // АДМИНИСТРАТОР
            if ($role == 'admin') {
                switch ($page) {
                    case 'dashboard': include 'admin_dashboard.php'; break;
                    case 'patients': include 'admin_patients.php'; break;
                    case 'doctors': include 'admin_doctors.php'; break;
                    case 'users': include 'admin_users.php'; break;
                    default: include 'admin_dashboard.php';
                }
            } 
            // ВРАЧ
            elseif ($role == 'doctor') {
                switch ($page) {
                    case 'dashboard': include 'doctor_dashboard.php'; break;
                    case 'appointments': include 'doctor_appointments.php'; break;
                    case 'medical_history': include 'doctor_medical_history.php'; break;
                    case 'tests': include 'doctor_tests.php'; break;
                    default: include 'doctor_dashboard.php';
                }
            } 
            // ПАЦИЕНТ
            else {
                switch ($page) {
                    case 'dashboard': include 'patient_dashboard.php'; break;
                    case 'appointments': include 'patient_appointments.php'; break;
                    case 'medical_history': include 'patient_medical_history.php'; break;
                    case 'tests': include 'patient_tests.php'; break;
                    default: include 'patient_dashboard.php';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>