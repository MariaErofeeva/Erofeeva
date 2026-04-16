<?php
// login.php - форма входа
require_once 'config.php';  // Сначала подключаем config.php (создаёт $pdo)
require_once 'auth.php';    // Потом auth.php (использует $pdo)

// Если пользователь уже авторизован, перенаправляем
if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    
    if (empty($login) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        if (login($login, $password, $pdo)) {  // $pdo определён в config.php
            header("Location: index.php");
            exit;
        } else {
            $error = 'Неверный логин или пароль';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация - Поликлиника</title>
    <link rel="stylesheet" href="style_login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🏥 Поликлиника</h1>
            <p>Войдите в систему</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" required autofocus>
            </div>
            
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit">Войти</button>
        </form>
        
        <div class="info">
            <h3>Тестовые данные для входа</h3>
            <div class="test-credentials">
                <p><strong>👑 Администратор:</strong> admin / admin123</p>
                <p><strong>👨‍⚕️ Врачи:</strong> doctor1 / admin123, doctor2 / admin123</p>
                <p><strong>👤 Пациенты:</strong> ivanov / admin123, petrova / admin123, sidorov / admin123</p>
            </div>
        </div>
    </div>
</body>
</html>