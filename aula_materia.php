<?php
require_once 'auth.php';
require_role(['profesor', 'estudiante']);
require_once 'config.php';
header("Content-Type: text/html; charset=UTF-8");

// Zona horaria
date_default_timezone_set('America/Bogota');

// 🔹 Obtener datos del usuario actual
$username = $_SESSION['username'] ?? null;
$stmtUser = $pdo->prepare("SELECT id, role, name FROM users WHERE username = ?");
$stmtUser->execute([$username]);
$usuario = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    die("❌ Error: No se encontró el usuario en la base de datos.");
}

$usuario_id = $usuario['id'];
$rol = $usuario['role'];
$nombre_usuario = $usuario['name'];

// 🔹 Obtener ID de la materia
$materia_id = $_GET['id'] ?? 0;

// 🔹 Obtener información de la materia
$stmtMateria = $pdo->prepare("SELECT * FROM materias WHERE id = ?");
$stmtMateria->execute([$materia_id]);
$materia = $stmtMateria->fetch(PDO::FETCH_ASSOC);

if (!$materia) {
    die("❌ Materia no encontrada.");
}

// --- Verificar inscripción del estudiante ---
$inscrito = false;
if ($rol === 'estudiante') {
    $stmtIns = $pdo->prepare("SELECT * FROM inscripciones WHERE id_materia = ? AND id_estudiante = ?");
    $stmtIns->execute([$materia_id, $usuario_id]);
    $inscrito = $stmtIns->rowCount() > 0;
}

$mensaje = "";

// --- Subir tarea (profesor) ---
if ($rol === 'profesor' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titulo_tarea'])) {
    $titulo = trim($_POST['titulo_tarea']);
    $descripcion = trim($_POST['descripcion']);
    $fecha_entrega = $_POST['fecha_entrega'] ?? null;

    $archivo = null;
    if (!empty($_FILES['archivo']['name'])) {
        $carpeta = "uploads/";
        if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);
        $archivo = $carpeta . basename($_FILES['archivo']['name']);
        move_uploaded_file($_FILES['archivo']['tmp_name'], $archivo);
    }

    $stmt = $pdo->prepare("INSERT INTO tareas (materia_id, titulo, descripcion, archivo, fecha_entrega) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$materia_id, $titulo, $descripcion, $archivo, $fecha_entrega]);

    header("Location: aula_materia.php?id=$materia_id&msg=tarea_ok");
    exit;
}

// --- Entregar tarea (estudiante) ---
if ($rol === 'estudiante' && $inscrito && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entregar_tarea_id'])) {
    $tarea_id = $_POST['entregar_tarea_id'];
    if (!empty($_FILES['entrega']['name'])) {
        $carpeta = "uploads/entregas/";
        if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);
        $archivo = $carpeta . $usuario_id . "_" . basename($_FILES['entrega']['name']);
        move_uploaded_file($_FILES['entrega']['tmp_name'], $archivo);

        $stmt = $pdo->prepare("INSERT INTO entregas (tarea_id, estudiante_id, archivo, fecha_entrega) VALUES (?, ?, ?, CURDATE())");
        $stmt->execute([$tarea_id, $usuario_id, $archivo]);
    }

    header("Location: aula_materia.php?id=$materia_id&msg=entrega_ok");
    exit;
}

// 🔹 Calificar entrega (profesor)
if ($rol === 'profesor' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calificar_id'])) {
    $entrega_id = $_POST['calificar_id'];
    $nota = $_POST['nota'] ?? null;
    $retro = $_POST['retro'] ?? null;

    $stmt = $pdo->prepare("UPDATE entregas SET calificacion = ?, retroalimentacion = ? WHERE id = ?");
    $stmt->execute([$nota, $retro, $entrega_id]);

    header("Location: aula_materia.php?id=$materia_id&msg=nota_ok");
    exit;
}

// --- Eliminar tarea (profesor)
if ($rol === 'profesor' && isset($_GET['eliminar_tarea'])) {
    $eliminar_id = $_GET['eliminar_tarea'];
    $stmtDelEnt = $pdo->prepare("DELETE FROM entregas WHERE tarea_id = ?");
    $stmtDelEnt->execute([$eliminar_id]);
    $stmtDel = $pdo->prepare("DELETE FROM tareas WHERE id = ?");
    $stmtDel->execute([$eliminar_id]);
    header("Location: aula_materia.php?id=$materia_id&msg=tarea_eliminada");
    exit;
}

// --- Obtener tareas ---
$stmtTareas = $pdo->prepare("SELECT * FROM tareas WHERE materia_id = ? ORDER BY id DESC");
$stmtTareas->execute([$materia_id]);
$tareas = $stmtTareas->fetchAll(PDO::FETCH_ASSOC);

// --- Mensajes ---
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'tarea_ok') $mensaje = "✅ Tarea publicada correctamente.";
    if ($_GET['msg'] === 'entrega_ok') $mensaje = "📤 Entrega enviada con éxito.";
    if ($_GET['msg'] === 'nota_ok') $mensaje = "📝 Calificación guardada.";
    if ($_GET['msg'] === 'tarea_eliminada') $mensaje = "🗑️ Tarea eliminada correctamente.";
    if ($_GET['msg'] === 'expulsado') $mensaje = "❌ Estudiante expulsado correctamente.";
}

// 🔹 Expulsar estudiante (solo profesor)
if ($rol === 'profesor' && isset($_GET['expulsar'])) {
    $expulsar_id = $_GET['expulsar'];
    $stmtDel = $pdo->prepare("DELETE FROM inscripciones WHERE id_estudiante = ? AND id_materia = ?");
    $stmtDel->execute([$expulsar_id, $materia_id]);
    header("Location: aula_materia.php?id=$materia_id&msg=expulsado");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aula Virtual - <?= htmlspecialchars($materia['titulo']) ?></title>

<style>
body { font-family: 'Poppins', sans-serif; background:#f4f7fb; margin:0; }
.navbar { background: linear-gradient(135deg, #0078ff, #00c6ff); display:flex; justify-content:space-between; align-items:center; padding:15px 40px; color:white; position:sticky; top:0; z-index:1000; }
.navbar .logo { font-weight:700; font-size:20px; }
.navbar ul { list-style:none; display:flex; gap:25px; margin:0; padding:0; }
.navbar a { color:white; text-decoration:none; }
.header { text-align:center; padding:40px 20px; background:white; border-bottom:3px solid #0078ff; }
.container { width:90%; max-width:1100px; margin:30px auto; }
.section { background:white; padding:25px; border-radius:15px; margin-bottom:30px; box-shadow:0 3px 10px #0001; }
.btn { background:#0078ff; color:white; padding:8px 15px; border:none; border-radius:8px; cursor:pointer; text-align:center; }
input, textarea { width:100%; padding:10px; margin-top:8px; border-radius:8px; border:1px solid #ccc; }
table { width:100%; border-collapse:collapse; margin-top:10px; }
th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
th { background:#0078ff; color:white; }

/* 🔹 NUEVO DISEÑO BONITO PARA LAS TAREAS */
.tareas-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 100px; }
.card-tarea { position: relative; background: white; padding: 10px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border: 1px solid #e8e8e8; transition: 0.3s ease; }
.card-tarea:hover { transform: translateY(-5px); box-shadow: 0 15px 20px rgba(0,0,0,0.15); }
.card-tarea h3 { margin:0; font-size:18px; color:#0078ff; }
.card-tarea p { margin-top:10px; color:#444; }
    
.card-tarea small { display:block; margin-top:10px; color:#555; font-weight:bold; }
.card-tarea .btn { margin-top:12px; }

/* 🔹 MARCA DE AGUA CALIFICADO */
.marca-calificado { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%) rotate(-25deg); font-size:32px; color:rgba(0,128,0,0.1); font-weight:bold; pointer-events:none; z-index:1000; }

/* 🔹 ESQUINA SUPERIOR DERECHA */
.esquina-calificado { position:absolute; top:10px; right:10px; background:#28a745; color:white; font-weight:bold; padding:5px 10px; border-radius:5px; font-size:12px; z-index:1001; }

/* 🔹 MENÚ DESPLEGABLE OTRAS ACTIVIDADES */
#otrasActividadesMenu a.btn { background:#0078ff; color:white; text-decoration:none; display:block; text-align:center; }
#otrasActividadesMenu a.btn:hover { background:#0056b3; }
</style>
</head>
<body>

<nav class="navbar">
    <div class="logo">🎓 Aula Virtual</div>
    <ul>
        <li><a href="rendimiento.php">📊 Rendimiento Estudiante</a></li>
        <li><a href="ver_materias.php">📚 Mis Materias</a></li>
        <li><a href="https://planeador.page.gd/" target="_blank" rel="noopener noreferrer">PLANEADOR</a></li>
        <li><a href="perfil.php">👤 Perfil</a></li>
        <li><a href="logout.php">🚪 Cerrar Sesión</a></li>

        <?php if ($rol === 'profesor'): ?>
        <li style="position:relative;">
            <a href="#" id="otrasActividadesBtn">🛠️ Otras Actividades ▼</a>
            <div id="otrasActividadesMenu" style="display:none; position:absolute; background:white; color:#333; top:35px; left:0; padding:10px; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.2); z-index:1001;">
                <a href="test.php" class="btn" style="margin:5px 0;">Test</a>
                <a href="actividad2.php" class="btn" style="margin:5px 0;">Quiz</a>
                <a href="actividad3.php" class="btn" style="margin:5px 0;">Evaluacion</a>
                <a href="actividad4.php" class="btn" style="margin:5px 0;">Seguimiento individual</a>
                <a href="actividad4.php" class="btn" style="margin:5px 0;">Enviar Circular</a>
            </div>
        </li>
        <?php endif; ?>
    </ul>
    <div class="user-info">
    <?php
    if ($rol === 'profesor') {
        echo "Bienvenido Profesor " . htmlspecialchars($nombre_usuario);
    } else {
        echo "Bienvenido Estudiante " . htmlspecialchars($nombre_usuario);
    }
    ?>
    </div>
</nav>

<script>
// Toggle del menú desplegable
const btn = document.getElementById('otrasActividadesBtn');
const menu = document.getElementById('otrasActividadesMenu');

btn?.addEventListener('click', (e) => {
    e.preventDefault();
    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
});

// Cerrar el menú al hacer clic fuera
document.addEventListener('click', (e) => {
    if (!btn.contains(e.target) && !menu.contains(e.target)) {
        menu.style.display = 'none';
    }
});
</script>

<div class="header">
    <img src="<?= htmlspecialchars($materia['logo']) ?>" width="100">
    <h1>🏫 <?= htmlspecialchars($materia['titulo']) ?></h1>
    <p><strong>Profesor:</strong> <?= htmlspecialchars($materia['docente']) ?></p>
    <p><em><?= htmlspecialchars($materia['objetivo']) ?></em></p>
</div>

<div class="container">

<?php if ($mensaje): ?>
    <div class="msg"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<?php if ($rol === 'profesor'): ?>
<div class="section">
    <h2>📢 Publicar nueva tarea</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Título:</label>
        <input type="text" name="titulo_tarea" required>
        <label>Descripción:</label>
        <textarea name="descripcion" rows="3"></textarea>
        <label>Fecha de entrega:</label>
        <input type="date" name="fecha_entrega">
        <label>Archivo (opcional):</label>
        <input type="file" name="archivo">
        <button type="submit" class="btn">📎 Publicar tarea</button>
    </form>
</div>

<div class="section">
    <h2>📦 Entregas de tareas</h2>
    <?php
    $stmtEnt = $pdo->prepare("
        SELECT e.id, u.name AS estudiante, t.titulo AS tarea, e.archivo, e.fecha_entrega,
               e.calificacion, e.retroalimentacion
        FROM entregas e
        JOIN users u ON e.estudiante_id = u.id
        JOIN tareas t ON e.tarea_id = t.id
        WHERE t.materia_id = ?
        ORDER BY e.fecha_entrega DESC
    ");
    $stmtEnt->execute([$materia_id]);
    $entregas = $stmtEnt->fetchAll(PDO::FETCH_ASSOC);

    if ($entregas) {
        echo "<table><tr><th>Estudiante</th><th>Tarea</th><th>Archivo</th><th>Fecha</th><th>Calificar</th></tr>";
        foreach ($entregas as $ent) {
            echo "<tr>
                    <td>" . htmlspecialchars($ent['estudiante']) . "</td>
                    <td>" . htmlspecialchars($ent['tarea']) . "</td>
                    <td><a href='" . htmlspecialchars($ent['archivo']) . "' target='_blank'>📎 Ver</a></td>
                    <td>" . htmlspecialchars(date("Y-m-d", strtotime($ent['fecha_entrega']))) . "</td>
                    <td>
                        <form method='POST' style='display:flex; flex-direction:column; gap:5px;'>
                            <input type='hidden' name='calificar_id' value='" . $ent['id'] . "'>
                            <input type='text' name='nota' placeholder='Nota (0-5)' value='" . htmlspecialchars($ent['calificacion'] ?? "") . "'>
                            <textarea name='retro' placeholder='Retroalimentación'>" . htmlspecialchars($ent['retroalimentacion'] ?? "") . "</textarea>
                            <button class='btn' type='submit'>💾 Guardar</button>
                        </form>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No hay entregas aún.</p>";
    }
    ?>
</div>
<?php endif; ?>

<div class="section">
    <h2>📝 Tareas publicadas</h2>
    <?php if ($tareas): ?>
        <div class="tareas-grid">
        <?php foreach ($tareas as $t): ?>
            <div class="card-tarea">
                <h3>📘 <?= htmlspecialchars($t['titulo']) ?></h3>
                <p><?= htmlspecialchars($t['descripcion']) ?></p>
                <small>📅 Fecha de entrega: <?= htmlspecialchars($t['fecha_entrega']) ?: 'No definida' ?></small>

                <?php if ($t['archivo']): ?>
                    <a href="<?= $t['archivo'] ?>" target="_blank" class="btn">📂 Ver archivo</a>
                <?php endif; ?>

                <?php
                $stmtCal = $pdo->prepare("SELECT calificacion FROM entregas WHERE tarea_id = ? LIMIT 1");
                $stmtCal->execute([$t['id']]);
                $cal = $stmtCal->fetch(PDO::FETCH_ASSOC);
                if ($cal && $cal['calificacion']) {
                    echo "<div class='marca-calificado'>TAREA CALIFICADA</div>";
                    echo "<div class='esquina-calificado'>Calificado</div>";
                }
                ?>

                <?php if ($rol === 'profesor'): ?>
                    <a href="aula_materia.php?id=<?= $materia_id ?>&eliminar_tarea=<?= $t['id'] ?>" 
                       onclick="return confirm('⚠️ ¿Seguro que quieres eliminar esta tarea? Se borrarán también todas las entregas.');"
                       class="btn" style="background:#dc3545; margin-top:8px;">🗑️ Eliminar tarea</a>
                <?php endif; ?>

                <?php if ($rol === 'estudiante' && $inscrito): ?>
                    <form method="POST" enctype="multipart/form-data" style="margin-top:10px;">
                        <input type="hidden" name="entregar_tarea_id" value="<?= $t['id'] ?>">
                        <input type="file" name="entrega" required>
                        <button type="submit" class="btn">📤 Enviar entrega</button>
                    </form>

                    <?php
                    $stmtEnt = $pdo->prepare("SELECT calificacion, retroalimentacion FROM entregas WHERE tarea_id = ? AND estudiante_id = ? LIMIT 1");
                    $stmtEnt->execute([$t['id'], $usuario_id]);
                    $entrega = $stmtEnt->fetch(PDO::FETCH_ASSOC);
                    if ($entrega && $entrega['calificacion']) {
                        echo "<div class='marca-calificado'>ENTREGA CALIFICADA</div>";
                        echo "<p>📊 Nota: " . htmlspecialchars($entrega['calificacion']) . "</p>";
                        if ($entrega['retroalimentacion']) echo "<p>💬 Retroalimentación: " . htmlspecialchars($entrega['retroalimentacion']) . "</p>";
                    }
                    ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No hay tareas publicadas aún.</p>
    <?php endif; ?>
</div>

<!-- 🔹 NUEVA SECCIÓN: OTRAS ACTIVIDADES -->
<div class="section">
    <h2>🎯 Otras actividades</h2>
    <?php
    $otras_actividades = [
        ['titulo' => 'Test de conocimientos', 'descripcion' => 'Realiza un test para evaluar tu conocimiento.'],
        ['titulo' => 'Quiz rápido', 'descripcion' => 'Responde un quiz de 10 preguntas.'],
        ['titulo' => 'Evaluación parcial', 'descripcion' => 'Entrega evaluación parcial de la materia.'],
        ['titulo' => 'Seguimiento individual', 'descripcion' => 'Actividad para seguimiento individual del estudiante.']
    ];
    ?>
    <div class="tareas-grid">
        <?php foreach ($otras_actividades as $act): ?>
            <div class="card-tarea" style="border: 1px solid #ffc107;">
                <h3>📝 <?= htmlspecialchars($act['titulo']) ?></h3>
                <p><?= htmlspecialchars($act['descripcion']) ?></p>
                <a href="#" class="btn" style="background:#ffc107; color:#333;">Acceder</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- 🔹 SECCIÓN USUARIOS INSCRITOS -->
<?php if ($rol === 'profesor'): ?>
<div class="section">
    <h2>👥 Estudiantes inscritos</h2>
    <?php
    $stmtEst = $pdo->prepare("SELECT u.id, u.name, u.username FROM inscripciones i JOIN users u ON i.id_estudiante = u.id WHERE i.id_materia = ?");
    $stmtEst->execute([$materia_id]);
    $estudiantes = $stmtEst->fetchAll(PDO::FETCH_ASSOC);

    if ($estudiantes) {
        echo "<table><tr><th>Nombre</th><th>Usuario</th><th>Acción</th></tr>";
        foreach ($estudiantes as $e) {
            echo "<tr>
                    <td>" . htmlspecialchars($e['name']) . "</td>
                    <td>" . htmlspecialchars($e['username']) . "</td>
                    <td><a href='aula_materia.php?id=$materia_id&expulsar=" . $e['id'] . "' onclick=\"return confirm('⚠️ ¿Seguro que quieres expulsar a este estudiante?');\" class='btn' style='background:#dc3545;'>Expulsar</a></td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No hay estudiantes inscritos aún.</p>";
    }
    ?>
</div>
<?php endif; ?>

</div>
</body>
</html>












