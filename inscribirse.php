<?php
require_once 'auth.php';
require_role(['estudiante']);
require_once 'config.php';

// 🔹 Verificar sesión
if (!isset($_SESSION['username'])) {
    die("Error: No hay sesión activa.");
}

// 🔹 Obtener datos del estudiante
$username = $_SESSION['username'];
$stmtUser = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmtUser->execute([$username]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Error: No se encontró el usuario en la base de datos.");
}

$estudiante_id = $user['id'];

// 🔹 Obtener ID de la materia desde la URL
$materia_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($materia_id <= 0) {
    die("Error: No se proporcionó el ID de la materia.");
}

// 🔹 Verificar si ya está inscrito
$stmt = $pdo->prepare("SELECT * FROM inscripciones WHERE id_estudiante = ? AND id_materia = ?");
$stmt->execute([$estudiante_id, $materia_id]);

if ($stmt->rowCount() === 0) {
    // 🔹 Insertar nueva inscripción
    $stmtIns = $pdo->prepare("INSERT INTO inscripciones (id_estudiante, id_materia) VALUES (?, ?)");
    $stmtIns->execute([$estudiante_id, $materia_id]);
}

// 🔹 Redirigir al aula virtual
header("Location: aula_materia.php?id=" . $materia_id);
exit;
?>

