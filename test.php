<?php
require_once 'auth.php';
require_role(['profesor', 'estudiante']);
require_once 'config.php';
header("Content-Type: text/html; charset=UTF-8");

$username = $_SESSION['username'] ?? null;
$stmtUser = $pdo->prepare("SELECT id, role, name FROM users WHERE username = ?");
$stmtUser->execute([$username]);
$usuario = $stmtUser->fetch(PDO::FETCH_ASSOC);
if (!$usuario) die("❌ Usuario no encontrado.");

$usuario_id = $usuario['id'];
$rol = $usuario['role'];
$nombre_usuario = $usuario['name'];

// Obtener materia_id
$materia_id = $_GET['materia_id'] ?? 0;
$stmtMateria = $pdo->prepare("SELECT * FROM materias WHERE id = ?");
$stmtMateria->execute([$materia_id]);
$materia = $stmtMateria->fetch(PDO::FETCH_ASSOC);
if (!$materia) die("❌ Materia no encontrada.");

// Crear test (solo profesor)
$mensaje = "";
if ($rol === 'profesor' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titulo_test'])) {
    $titulo = trim($_POST['titulo_test']);
    $pregunta = trim($_POST['pregunta']);
    $opciones = json_encode(array_map('trim', explode("\n", $_POST['opciones'])));
    $respuesta_correcta = intval($_POST['respuesta_correcta']);
    $stmt = $pdo->prepare("INSERT INTO tests (materia_id, titulo, pregunta, opciones, respuesta_correcta) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$materia_id, $titulo, $pregunta, $opciones, $respuesta_correcta]);
    $mensaje = "✅ Test creado correctamente.";
}

// Obtener tests de la materia
$stmtTests = $pdo->prepare("SELECT * FROM tests WHERE materia_id = ? ORDER BY id DESC");
$stmtTests->execute([$materia_id]);
$tests = $stmtTests->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Test - <?= htmlspecialchars($materia['titulo']) ?></title>
<style>
body { font-family: 'Poppins', sans-serif; background:#f4f7fb; margin:0; padding:20px; }
.container { max-width:800px; margin:0 auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
h1, h2 { color:#0078ff; }
input, textarea, select, button { width:100%; padding:10px; margin:5px 0 15px 0; border-radius:8px; border:1px solid #ccc; }
button { background:#0078ff; color:white; border:none; cursor:pointer; }
.msg { padding:10px; background:#28a745; color:white; border-radius:8px; margin-bottom:15px; }
.test-card { border:1px solid #0078ff; padding:15px; border-radius:10px; margin-bottom:20px; }
.test-card h3 { margin-top:0; }
</style>
</head>
<body>
<div class="container">
    <h1>🎯 Tests - <?= htmlspecialchars($materia['titulo']) ?></h1>
    <?php if ($mensaje): ?><div class="msg"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>

    <?php if ($rol === 'profesor'): ?>
    <div class="section">
        <h2>📌 Crear nuevo test</h2>
        <form method="POST">
            <label>Título del test:</label>
            <input type="text" name="titulo_test" required>
            <label>Pregunta:</label>
            <textarea name="pregunta" rows="3" required></textarea>
            <label>Opciones (una por línea):</label>
            <textarea name="opciones" rows="4" placeholder="Escribe una opción por línea" required></textarea>
            <label>Respuesta correcta (índice empezando desde 0):</label>
            <input type="number" name="respuesta_correcta" min="0" required>
            <button type="submit">💾 Guardar Test</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="section">
        <h2>📝 Tests disponibles</h2>
        <?php if ($tests): ?>
            <?php foreach ($tests as $t): ?>
                <div class="test-card">
                    <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                    <p><?= htmlspecialchars($t['pregunta']) ?></p>
                    <?php
                    $opciones = json_decode($t['opciones'], true) ?? [];
                    if ($rol === 'estudiante') {
                        echo "<form method='POST' action='resolver_test.php?test_id={$t['id']}'>";
                        foreach ($opciones as $i => $op) {
                            echo "<label><input type='radio' name='respuesta' value='{$i}' required> " . htmlspecialchars($op) . "</label><br>";
                        }
                        echo "<button type='submit'>✅ Enviar respuesta</button>";
                        echo "</form>";
                    } else {
                        echo "<ul>";
                        foreach ($opciones as $i => $op) {
                            $marcar = ($i == $t['respuesta_correcta']) ? " (Correcta)" : "";
                            echo "<li>" . htmlspecialchars($op) . $marcar . "</li>";
                        }
                        echo "</ul>";
                    }
                    ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay tests disponibles.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>

