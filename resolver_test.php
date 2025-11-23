<?php
require_once 'auth.php';
require_role(['estudiante']);
require_once 'config.php';

$usuario_id = $_SESSION['user_id'] ?? 0;
$test_id = $_GET['test_id'] ?? 0;

// Obtener test
$stmt = $pdo->prepare("SELECT * FROM tests WHERE id = ?");
$stmt->execute([$test_id]);
$test = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$test) die("Test no encontrado.");

$respuesta = intval($_POST['respuesta']);
$correcta = ($respuesta == $test['respuesta_correcta']) ? 1 : 0;

// Guardar respuesta
$stmtIns = $pdo->prepare("INSERT INTO respuestas_test (test_id, estudiante_id, respuesta, correcta) VALUES (?, ?, ?, ?)");
$stmtIns->execute([$test_id, $usuario_id, $respuesta, $correcta]);

header("Location: aula_materia.php?id={$test['materia_id']}&msg=test_resuelto");
exit;
