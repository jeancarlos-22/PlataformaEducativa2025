<?php
require_once 'auth.php';
require_role(['profesor']); // Solo profesores
require_once 'config.php';
header("Content-Type: text/html; charset=UTF-8");

// 🔹 Obtener datos del profesor actual
$username = $_SESSION['username'] ?? null;
$stmtProf = $pdo->prepare("SELECT id, name FROM users WHERE username = ?");
$stmtProf->execute([$username]);
$profesor = $stmtProf->fetch(PDO::FETCH_ASSOC);

if (!$profesor) die("❌ Profesor no encontrado.");
$profesor_name = $profesor['name'];

// 🔹 Obtener todos los estudiantes que hayan entregado al menos una tarea
$stmtEstudiantes = $pdo->prepare("
    SELECT DISTINCT u.id, u.name
    FROM users u
    JOIN entregas e ON u.id = e.estudiante_id
    JOIN tareas t ON e.tarea_id = t.id
    ORDER BY u.name ASC
");
$stmtEstudiantes->execute();
$estudiantes = $stmtEstudiantes->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Contar todas las tareas
$stmtTotalTareas = $pdo->prepare("SELECT COUNT(*) FROM tareas");
$stmtTotalTareas->execute();
$totalTareas = $stmtTotalTareas->fetchColumn();

// Datos para gráficos
$labels = [];
$entregasData = [];
$promedioData = [];
$lowPerformance = [];

foreach ($estudiantes as $est) {
    $stmtEntregas = $pdo->prepare("SELECT COUNT(*) FROM entregas WHERE estudiante_id = ?");
    $stmtEntregas->execute([$est['id']]);
    $totalEntregas = $stmtEntregas->fetchColumn();

    $stmtCalificadas = $pdo->prepare("SELECT COUNT(*) FROM entregas WHERE estudiante_id = ? AND calificacion IS NOT NULL");
    $stmtCalificadas->execute([$est['id']]);
    $entregasCalificadas = $stmtCalificadas->fetchColumn();

    $stmtPromedio = $pdo->prepare("SELECT AVG(calificacion) FROM entregas WHERE estudiante_id = ? AND calificacion IS NOT NULL");
    $stmtPromedio->execute([$est['id']]);
    $promedioNota = $stmtPromedio->fetchColumn();
    $promedioNota = $promedioNota ? round($promedioNota,2) : 0;

    $labels[] = $est['name'];
    $entregasData[] = $totalEntregas;
    $promedioData[] = $promedioNota;
    $lowPerformance[] = $promedioNota < 3.0 ? true : false;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rendimiento Estudiantes</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family:'Poppins',sans-serif; background:#f4f7fb; margin:0; }
.navbar { background: linear-gradient(135deg,#0078ff,#00c6ff); display:flex; justify-content:space-between; align-items:center; padding:15px 40px; color:white; position:sticky; top:0; z-index:1000; }
.navbar .logo { font-weight:700; font-size:20px; }
.navbar ul { list-style:none; display:flex; gap:25px; margin:0; padding:0; }
.navbar a { color:white; text-decoration:none; transition:0.2s; }
.navbar a:hover { text-decoration:underline; }
.container { width:90%; max-width:1200px; margin:30px auto; }
h1,h2 { color:#0078ff; }
.section { background:white; padding:25px; border-radius:15px; margin-bottom:30px; box-shadow:0 3px 15px #0002; transition:0.3s; }
.section:hover { transform:translateY(-3px); box-shadow:0 6px 25px #0003; }

.table-wrapper { overflow-x:auto; }
table { width:100%; border-collapse:collapse; margin-top:10px; transition:0.3s; }
th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; transition:0.2s; }
th { background:#0078ff; color:white; }
tr:hover { background:#f0f8ff; }
.low { background:#ffe6e6; } /* Bajo rendimiento */
.status { font-weight:bold; }
.cards { display:flex; flex-wrap:wrap; gap:15px; margin-bottom:25px; }
.card { flex:1; min-width:200px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 15px #0001; text-align:center; transition:0.3s; }
.card h3 { margin:0 0 10px 0; color:#0078ff; }
canvas { margin-top:30px; }
</style>
</head>
<body>

<nav class="navbar">
    <div class="logo">🎓 Aula Virtual</div>
    <ul>
        <li><a href="ver_materias.php">📚 Mis Materias</a></li>
        <li><a href="perfil.php">👤 Perfil</a></li>
        <li><a href="logout.php">🚪 Cerrar Sesión</a></li>
    </ul>
    <div class="user-info">Bienvenido, <?= htmlspecialchars($profesor_name) ?></div>
</nav>

<div class="container">
    <h1>📊 Rendimiento de Estudiantes</h1>

    <div class="cards">
        <div class="card">
            <h3>Total Estudiantes</h3>
            <p><?= count($estudiantes) ?></p>
        </div>
        <div class="card">
            <h3>Total Tareas</h3>
            <p><?= $totalTareas ?></p>
        </div>
        <div class="card">
            <h3>Promedio General</h3>
            <p><?= $promedioData ? number_format(array_sum($promedioData)/count($promedioData),2) : '-' ?></p>
        </div>
    </div>

    <div class="section table-wrapper">
        <h2>🏆 Ranking de Estudiantes</h2>
        <table>
            <tr>
                <th>Estudiante</th>
                <th>Total Entregas</th>
                <th>Promedio Nota</th>
                <th>Total Tareas</th>
                <th>Entregas Pendientes</th>
            </tr>
            <?php foreach ($estudiantes as $i => $est): 
                $entregas = $entregasData[$i];
                $promedio = $promedioData[$i];
                $pendientes = $totalTareas - $entregas;
                $lowClass = $lowPerformance[$i] ? 'low' : '';
            ?>
            <tr class="<?= $lowClass ?>">
                <td><?= htmlspecialchars($est['name']) ?></td>
                <td><?= $entregas ?></td>
                <td class="status"><?= $promedio ?></td>
                <td><?= $totalTareas ?></td>
                <td><?= $pendientes ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top:10px;"><span style="background:#ffe6e6; padding:3px 6px; border-radius:4px;">Bajo rendimiento (Promedio &lt; 3)</span></p>
    </div>

    <div class="section">
        <h2>📊 Gráficos de Rendimiento</h2>
        <canvas id="entregasChart"></canvas>
        <canvas id="notasChart"></canvas>
    </div>
</div>

<script>
const labels = <?= json_encode($labels) ?>;
const entregasData = <?= json_encode($entregasData) ?>;
const promedioData = <?= json_encode($promedioData) ?>;

const ctx1 = document.getElementById('entregasChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Entregas',
            data: entregasData,
            backgroundColor: 'rgba(0, 120, 255, 0.6)',
            borderColor: 'rgba(0, 120, 255, 1)',
            borderWidth: 1
        }]
    },
    options: { responsive:true, plugins:{legend:{display:true}}, scales:{y:{beginAtZero:true}} }
});

const ctx2 = document.getElementById('notasChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Promedio Nota',
            data: promedioData,
            backgroundColor: promedioData.map(n => n < 3 ? 'rgba(255,0,0,0.6)' : 'rgba(0,200,0,0.6)'),
            borderColor: 'rgba(0,0,0,0.2)',
            borderWidth: 1
        }]
    },
    options: { responsive:true, plugins:{legend:{display:true}}, scales:{y:{beginAtZero:true, max:5}} }
});
</script>

</body>
</html>





