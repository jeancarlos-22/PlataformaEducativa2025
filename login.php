<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$errors = [];
$csrf = $_SESSION['csrf_token'] ?? '';
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $csrf) {
    header("Location: index.php?msg=" . urlencode("Token inválido"));
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header("Location: index.php?msg=" . urlencode("Todos los campos son requeridos"));
    exit;
}

// Buscar usuario
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
$stmt->execute([':username' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    // Guardar en sesión
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    // Log simple
    log_action($conn, $user['id'], 'login', "Usuario inició sesión");

    // Redirección por rol
    if ($user['role'] === 'admin') {
        header('Location: admin.php');
    } elseif ($user['role'] === 'profesor') {
        header('Location: profesor.php');
    } else {
        header('Location: estudiante.php');
    }
    exit;
} else {
    header("Location: index.php?msg=" . urlencode("Usuario o contraseña incorrectos"));
    exit;
}


