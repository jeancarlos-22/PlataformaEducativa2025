<?php
require_once 'config.php';
require_once 'auth.php';

// Solo usuarios logueados
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; // 'profesor' o 'estudiante'
$mensaje = "";

// Si el usuario es estudiante, verificar si ya está inscrito
if ($role === 'estudiante') {
    $stmt = $pdo->prepare("SELECT * FROM inscripciones WHERE estudiante_id = ? AND materia = 'Español'");
    $stmt->execute([$user_id]);
    $inscrito = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Si el estudiante se inscribe
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscribirse'])) {
        if (!$inscrito) {
            $stmt = $pdo->prepare("INSERT INTO inscripciones (estudiante_id, materia) VALUES (?, 'Español')");
            $stmt->execute([$user_id]);
            $mensaje = "✅ Te has inscrito correctamente al aula de Español.";
            $inscrito = true;
        } else {
            $mensaje = "⚠️ Ya estás inscrito en esta materia.";
        }
    }
}

// Si el usuario es profesor, puede enviar tareas
if ($role === 'profesor' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['publicar_tarea'])) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    if ($titulo && $descripcion) {
        $stmt = $pdo->prepare("INSERT INTO tareas (materia, profesor_id, titulo, descripcion, fecha_publicacion) VALUES ('Español', ?, ?, ?, NOW())");
        $stmt->execute([$user_id, $titulo, $descripcion]);
        $mensaje = "✅ Tarea publicada exitosamente.";
    } else {
        $mensaje = "⚠️ Debes completar todos los campos.";
    }
}

// Obtener todas las tareas del aula de Español
$stmt = $pdo->query("SELECT t.titulo, t.descripcion, t.fecha_publicacion, u.name AS profesor
                     FROM tareas t
                     JOIN users u ON t.profesor_id = u.id
                     WHERE t.materia = 'Español'
                     ORDER BY t.fecha_publicacion DESC");
$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula de Español</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            background: #fff;
            margin: 40px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            margin-top: 20px;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #0056b3;
        }
        .mensaje {
            margin-top: 15px;
            text-align: center;
            font-weight: bold;
            color: green;
        }
        .tarea {
            background: #f0f4ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .tarea h3 {
            margin: 0;
        }
        .tarea small {
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Aula de Español 📘</h1>

        <?php if ($mensaje): ?>
            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <!-- Zona de estudiante -->
        <?php if ($role === 'estudiante'): ?>
            <?php if (!$inscrito): ?>
                <form method="POST">
                    <button type="submit" name="inscribirse">Inscribirme al aula de Español</button>
                </form>
            <?php else: ?>
                <h2>Bienvenido al aula de Español 👋</h2>
                <p>Aquí podrás ver las tareas publicadas por tu profesor.</p>

                <?php if (count($tareas) > 0): ?>
                    <?php foreach ($tareas as $t): ?>
                        <div class="tarea">
                            <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                            <p><?= nl2br(htmlspecialchars($t['descripcion'])) ?></p>
                            <small>Profesor: <?= htmlspecialchars($t['profesor']) ?> | <?= htmlspecialchars($t['fecha_publicacion']) ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No hay tareas publicadas aún.</p>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Zona de profesor -->
        <?php if ($role === 'profesor'): ?>
            <h2>Publicar nueva tarea ✏️</h2>
            <form method="POST">
                <input type="text" name="titulo" placeholder="Título de la tarea" required>
                <textarea name="descripcion" rows="4" placeholder="Descripción de la tarea" required></textarea>
                <button type="submit" name="publicar_tarea">Publicar Tarea</button>
            </form>

            <h2 style="margin-top: 30px;">Tareas publicadas</h2>
            <?php if (count($tareas) > 0): ?>
                <?php foreach ($tareas as $t): ?>
                    <div class="tarea">
                        <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($t['descripcion'])) ?></p>
                        <small>Publicado el <?= htmlspecialchars($t['fecha_publicacion']) ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No has publicado tareas todavía.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>


