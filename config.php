<?php

// Mostrar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inicia la sesión solo si no hay ninguna activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Datos de conexión
$dbHost = 'sql313.infinityfree.com';
$dbUser = 'if0_40239206';
$dbPass = 'Ur2AdqdhxWmI5k';
$dbName = 'if0_40239206_aulavirtual2025';
$dbPort = 3306;
$charset = 'utf8mb4';

//
// ───────────────────────────────────────────────────────────────────────────
//   1️⃣ CONEXIÓN MySQLi (CORRECTA)
// ───────────────────────────────────────────────────────────────────────────
//
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if ($conn->connect_errno) {
    die("Error al conectar con la base de datos (MySQLi): " . $conn->connect_error);
}

// Fuerza UTF-8 REAL en MySQLi
$conn->set_charset("utf8mb4");


//
// ───────────────────────────────────────────────────────────────────────────
//   2️⃣ CONEXIÓN PDO (CORREGIDA - AQUÍ ESTABA EL PROBLEMA)
// ───────────────────────────────────────────────────────────────────────────
//
try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=$charset;port=$dbPort",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4" // ← LA LÍNEA QUE FALTABA
        ]
    );
} catch (PDOException $e) {
    die("Error al conectar con la base de datos (PDO): " . $e->getMessage());
}


//
// ───────────────────────────────────────────────────────────────────────────
//   3️⃣ GENERAR TOKEN CSRF
// ───────────────────────────────────────────────────────────────────────────
//
if (!isset($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
    }
}


//
// ───────────────────────────────────────────────────────────────────────────
//   4️⃣ FUNCIÓN DE LOGS
// ───────────────────────────────────────────────────────────────────────────
//
function log_action($conn, $user_id, $action, $detail = null) {
    $sql = "INSERT INTO logs (user_id, action, detail) VALUES (?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iss", $user_id, $action, $detail);
        $stmt->execute();
        $stmt->close();
    }
}


//
// ───────────────────────────────────────────────────────────────────────────
//   5️⃣ FUNCIÓN PARA ESCAPAR HTML
// ───────────────────────────────────────────────────────────────────────────
//
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

?>
