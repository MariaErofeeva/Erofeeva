<?php
// config.php - подключение к базе данных
session_start();

$host = '134.90.167.42';
$port = 10306;  // МЕНЯЕМ НА 10306 (как в рабочем проекте)
$user = 'Erofeeva';
$password = '_q0N_r';
$database = 'project_Erofeeva';

// 1. MySQLi подключение
$connection = mysqli_connect($host, $user, $password, $database, $port);

if (!$connection) {
    die('Ошибка подключения mysqli: ' . mysqli_connect_error());
}
mysqli_set_charset($connection, 'utf8mb4');

// 2. PDO подключение
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Ошибка подключения PDO: ' . $e->getMessage());
}

// Проверка (можно убрать после отладки)
// echo "Подключено успешно!";
?>