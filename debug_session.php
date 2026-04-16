<?php
require_once 'config.php';
require_once 'auth.php';

echo "<h2>Отладка сессии</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['doctor_id'])) {
    echo "<h3>Проверка SQL для врача ID={$_SESSION['doctor_id']}</h3>";
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM appointments WHERE doctor_id = ?");
    $stmt->execute([$_SESSION['doctor_id']]);
    $cnt = $stmt->fetch();
    echo "Найдено приёмов: " . $cnt['cnt'];
}

if (isset($_SESSION['patient_id'])) {
    echo "<h3>Проверка SQL для пациента ID={$_SESSION['patient_id']}</h3>";
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM appointments WHERE patient_id = ?");
    $stmt->execute([$_SESSION['patient_id']]);
    $cnt = $stmt->fetch();
    echo "Найдено приёмов: " . $cnt['cnt'];
}
?>