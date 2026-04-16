<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function login($login, $password, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['role'] = $user['role'];
        
        // Обязательно получаем ID врача или пациента
        if ($user['role'] == 'doctor') {
            $stmt2 = $pdo->prepare("SELECT id, first_name, last_name FROM doctors WHERE login = ?");
            $stmt2->execute([$user['login']]);
            $doc = $stmt2->fetch();
            if ($doc) {
                $_SESSION['doctor_id'] = $doc['id'];
                $_SESSION['full_name'] = $doc['last_name'] . ' ' . $doc['first_name'];
            }
        } elseif ($user['role'] == 'patient') {
            $stmt2 = $pdo->prepare("SELECT id, first_name, last_name FROM patients WHERE login = ?");
            $stmt2->execute([$user['login']]);
            $pat = $stmt2->fetch();
            if ($pat) {
                $_SESSION['patient_id'] = $pat['id'];
                $_SESSION['full_name'] = $pat['last_name'] . ' ' . $pat['first_name'];
            }
        } else {
            $_SESSION['full_name'] = 'Admin';
        }
        return true;
    }
    return false;
}

function logout() {
    session_destroy();
    header("Location: login.php");
    exit;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        die("Доступ запрещён");
    }
}
?>